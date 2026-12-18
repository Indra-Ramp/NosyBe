<?php

namespace Bungalows\controllers;

use Bungalows\Dates;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Bungalows\model\Sejour;
use Bungalows\model\Tarification;
use Flight;

class ReservationController {
    public static function devis(): void {
        $demande = self::demande();
        $jour = self::jourDuFormulaire();
        $analyse = self::analyser($demande, $jour);

        HomeController::page([
            'saisie' => $demande,
            'jour' => $jour,
            'resultat' => $analyse['resultat'],
            'message' => empty($analyse['resultat']['erreurs'])
                ? ['type' => 'ok', 'texte' => 'Demande acceptable']
                : ['type' => 'erreur', 'texte' => 'La demande présente des erreurs.'],
        ]);
    }

    public static function reserver(): void {
        $demande = self::demande();
        $jour = self::jourDuFormulaire();
        $analyse = self::analyser($demande, $jour);

        if (!empty($analyse['resultat']['erreurs'])) {
            HomeController::page([
                'saisie' => $demande,
                'jour' => $jour,
                'resultat' => $analyse['resultat'],
                'message' => ['type' => 'erreur', 'texte' => 'Réservation refusée.'],
            ]);
            return;
        }

        $reservation = new Reservation();
        $issue = $reservation->reserver($demande, $analyse['devis'], $jour);
        HomeController::page([
            'saisie' => $demande,
            'jour' => $jour,
            'resultat' => $issue['ok']
                ? ['erreurs' => [], 'lignes' => $analyse['resultat']['lignes'], 'detail' => $analyse['resultat']['detail'], 'reservable' => false]
                : ['erreurs' => [$issue['message']], 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => ['type' => $issue['ok'] ? 'ok' : 'erreur', 'texte' => $issue['message']],
        ]);
    }

    public static function annuler(int|string $id): void {
        $jour = self::jourDuFormulaire();
        $idReservation = filter_var($id, FILTER_VALIDATE_INT);

        if ($idReservation === false || $idReservation < 1) {
            HomeController::page([
                'jour' => $jour,
                'message' => ['type' => 'erreur', 'texte' => 'Numéro de réservation invalide.'],
            ]);
            return;
        }

        $issue = (new Reservation())->annuler((int) $idReservation, $jour);
        HomeController::page([
            'jour' => $jour,
            'message' => [
                'type' => $issue['ok'] ? 'ok' : 'erreur',
                'texte' => $issue['ok']
                    ? $issue['message']
                        . ' Pénalité: ' . number_format((int) $issue['penalite'], 0, ',', ' ') . ' Ar.'
                        . ' Remboursement: ' . number_format((int) $issue['remboursement'], 0, ',', ' ') . ' Ar.'
                        . ' Reste dû: ' . number_format((int) $issue['reste_du'], 0, ',', ' ') . ' Ar.'
                    : $issue['message'],
            ],
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    public static function demande(): array {
        $d = Flight::request()->data;
        return [
            'id_bungalow' => filter_var($d->id_bungalow ?? null, FILTER_VALIDATE_INT) ?: 0,
            'nom_client' => trim((string) ($d->nom_client ?? '')),
            'email' => trim((string) ($d->email ?? '')),
            'arrivee' => (string) ($d->arrivee ?? ''),
            'depart' => (string) ($d->depart ?? ''),
            'adultes' => $d->adultes ?? '',
            'enfants' => $d->enfants ?? '',
        ];
    }

    private static function jourDuFormulaire(): string {
        $d = Flight::request()->data;
        $jour = trim((string) ($d->jour ?? ''));
        return $jour !== '' ? $jour : date('Y-m-d');
    }

    private static function analyser(array $demande, string $jour): array {
        $erreurs = [];
        $devis = null;

        $jourValide = Dates::lire($jour);
        if ($jourValide === null) {
            $erreurs[] = 'Date du jour invalide';
        }

        $arrivee = Dates::lire($demande['arrivee']);
        $depart = Dates::lire($demande['depart']);
        $datesValides = $arrivee !== null && $depart !== null;

        if (!$datesValides) {
            $erreurs[] = 'Date invalide';
        } else {
            if (Dates::ecartJours($jour, $demande['arrivee']) < 0) {
                $erreurs[] = "L'arrivée est dans le passé";
            }
            if (Dates::ecartJours($demande['arrivee'], $demande['depart']) <= 0) {
                $erreurs[] = 'Le départ doit être strictement après l’arrivée';
            }

            $nombreNuits = count(Dates::nuits($demande['arrivee'], $demande['depart']));
            if ($nombreNuits > 30) {
                $erreurs[] = 'Le séjour ne doit pas dépasser 30 nuits';
            }
        }

        $adultes = filter_var($demande['adultes'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $enfants = filter_var($demande['enfants'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($adultes === false || $enfants === false) {
            $erreurs[] = 'Adultes et enfants doivent être des entiers positifs';
        } else {
            if ($adultes < 1) {
                $erreurs[] = 'Il faut au moins un adulte';
            }
            $places = $adultes + intdiv($enfants + 1, 2);
        }

        $bungalow = (new Bungalow())->find($demande['id_bungalow']);
        if ($bungalow === null) {
            $erreurs[] = 'Le numéro de bungalow est inexistant';
        } elseif (isset($places) && $places > (int) $bungalow['capacite']) {
            $erreurs[] = 'Capacité dépassée';
        }

        if ($datesValides && empty(array_filter($erreurs, static fn($e) => str_contains(strtolower($e), 'date') || str_contains(strtolower($e), 'départ') || str_contains(strtolower($e), 'nuit') || str_contains(strtolower($e), 'adulte') || str_contains(strtolower($e), 'capacité')))) {
            $minimum = (new Sejour())->getSejourMin(Dates::nuits($demande['arrivee'], $demande['depart']));
            if (count(Dates::nuits($demande['arrivee'], $demande['depart'])) < $minimum) {
                $erreurs[] = "Séjour minimal de {$minimum} nuits";
            }
            if ($bungalow !== null && !(new Reservation())->estDisponible(
                $demande['id_bungalow'], $demande['arrivee'], $demande['depart'
                ]
            )) {
                $erreurs[] = 'Bungalow occupé pour cette période';
            }
        }

        $reservable = empty($erreurs);
        $lignes = [];
        $detail = [];

        if ($reservable) {
            $devis = (new Tarification())->calculerSejour(
                (int) $bungalow['prix_base'],
                $demande['arrivee'],
                $demande['depart'],
                (int) $adultes,
                $demande['email'],
                $jour
            );
            $remise = $devis['remise'];
            $remiseTexte = $remise['pourcentage'] === 0
                ? 'aucune'
                : ($remise['type'] === 'longue_duree' ? 'longue durée' : 'fidélité') . ' ' . $remise['pourcentage'] . ' %';

            $lignes = [
                ['Nombre de nuits', $devis['nuits']],
                ['Sous-total', $devis['sous_total']],
                ['Remise', $remiseTexte],
                ['Net', $devis['net']],
                ['Taxe de séjour', $devis['taxe']],
                ['Total', $devis['net'] + $devis['taxe']],
                ['Acompte', $devis['acompte']],
            ];
            $detail = array_map(static fn(array $n) => [$n['nuit'], $n['prix']], $devis['detail']);
        }

        return [
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $lignes,
                'detail' => $detail,
                'reservable' => $reservable,
            ],
            'devis' => $devis,
        ];
    }
}
