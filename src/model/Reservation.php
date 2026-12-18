<?php

    namespace Bungalows\model;

use Bungalows\Dates;
use DateTimeImmutable;
use Throwable;

    class Reservation extends BaseModel {
        private static int $MAX_NB_NUIT = 30;
        public function all() {
            return $this->query("SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id")->fetchAll();
        }

        public function validerDate(array $payload) {
            $arrivee = Dates::lire($payload['arrivee'] ?? '');
            $depart = Dates::lire($payload['depart'] ?? '');
            if ($arrivee === null || $depart === null) {
                return 'Date invalide';
            }

            $jour = $payload['jour'] ?? (new DateTimeImmutable())->format('Y-m-d');
            if (Dates::ecartJours($jour, $payload['arrivee']) < 0) {
                return "L'arrivée ne peut pas être dans le passé";
            }
            if (Dates::ecartJours($payload['arrivee'], $payload['depart']) <= 0) {
                return "Le départ doit être strictement après l'arrivée";
            }
            if (count(Dates::nuits($payload['arrivee'], $payload['depart'])) > Reservation::$MAX_NB_NUIT) {
                return 'Le séjour ne doit pas dépasser 30 nuits';
            }
            return null;
        }

        public function validerCapacite(array $payload) {
            $nbAdulte = filter_var($payload['adultes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            $nbEnfant = filter_var($payload['enfants'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if($nbAdulte === false || $nbEnfant === false) {
                return "Entrez un entier valide pour le nombre d'enfants et adultes";
            }
            if($nbAdulte === 0) {
                return "Il doit y avoir au moins un adulte";
            }
            $total = $nbAdulte + intdiv($nbEnfant + 1, 2);
            $bungalow = new Bungalow();
            $bung = $bungalow->find($payload['id_bungalow']);
            $capacite = (int) $bung['capacite'];
            if($total > $capacite) {
                return "Le total des membres depassent la capacite du bungalow";
            }
            return null;
        }

        public function validerSejourMin(array $payload) {
            $nuits = Dates::nuits($payload['arrivee'], $payload['depart']);
            $sejour = new Sejour();
            $sejourMin = $sejour->getSejourMin($nuits);
            if(count($nuits) < $sejourMin) {
                return "Le nombre de nuits minimal est de " . $sejourMin . " pour cette date";
            }
            return null;
        }

        public function estDisponible(int $idBungalow, string $arrivee, string $depart, ?int $idReservation = null): bool {
            $sql = "SELECT COUNT(*) AS total FROM (
                    SELECT r.id FROM reservation r
                    WHERE r.id_bungalow = :id_reservation
                      AND r.statut = 'CONFIRMEE'
                      AND r.arrivee < :depart_reservation
                      AND r.depart > :arrivee_reservation
                      AND (:id_a_ignorer IS NULL OR r.id != :id_a_ignorer)
                    UNION ALL
                    SELECT f.id FROM fermeture f
                    WHERE f.id_bungalow = :id_fermeture
                      AND f.debut < :depart_fermeture
                      AND f.fin > :arrivee_fermeture
                    ) AS conflits";

            $resultat = $this->query($sql, [
                'id_reservation' => $idBungalow,
                'depart_reservation' => $depart,
                'arrivee_reservation' => $arrivee,
                'id_a_ignorer' => $idReservation,
                'id_fermeture' => $idBungalow,
                'depart_fermeture' => $depart,
                'arrivee_fermeture' => $arrivee,
            ])->fetch();

            return (int) $resultat['total'] === 0;
        }

        public function reserver(array $demande, array $devis, string $jour): array {
            $this->db->exec('BEGIN IMMEDIATE');

            try {
                $bungalow = $this->query(
                    'SELECT id FROM bungalow WHERE id = :id',
                    ['id' => $demande['id_bungalow']]
                )->fetch();
                if (!$bungalow) {
                    $this->db->rollBack();
                    return ['ok' => false, 'message' => 'Le numéro de bungalow est inexistant.'];
                }

                if (!$this->estDisponible(
                    $demande['id_bungalow'],
                    $demande['arrivee'],
                    $demande['depart']
                )) {
                    $this->db->rollBack();
                    return ['ok' => false, 'message' => 'Ce bungalow est déjà occupé pour cette période.'];
                }

                $stmt = $this->db->prepare(
                    'INSERT INTO reservation
                     (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut,
                      net, taxe, verse, cree_le)
                     VALUES
                     (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                      \'CONFIRMEE\', :net, :taxe, :verse, :cree_le)'
                );
                $stmt->execute([
                    'id_bungalow' => $demande['id_bungalow'],
                    'nom_client' => $demande['nom_client'],
                    'email' => $demande['email'],
                    'arrivee' => $demande['arrivee'],
                    'depart' => $demande['depart'],
                    'adultes' => $demande['adultes'],
                    'enfants' => $demande['enfants'],
                    'net' => $devis['net'],
                    'taxe' => $devis['taxe'],
                    'verse' => $devis['acompte'],
                    'cree_le' => $jour,
                ]);

                $id = (int) $this->db->lastInsertId();
                $this->db->commit();
                return ['ok' => true, 'message' => 'Réservation enregistrée.', 'id' => $id];
            } catch (Throwable $exception) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                return ['ok' => false, 'message' => 'Réservation impossible: ' . $exception->getMessage()];
            }
        }
    }

?>