<?php

namespace Bungalows\model;

use Bungalows\Dates;

use DateTimeImmutable;

class Tarification extends BaseModel {
    public function calculerRemiseLongueDuree(int $sousTotal, int $nombreNuits): array {
        $pourcentage = 0;

        if ($nombreNuits >= 14) {
            $pourcentage = 15;
        } elseif ($nombreNuits >= 7) {
            $pourcentage = 10;
        }

        $montantRemise = intdiv($sousTotal * $pourcentage + 50, 100);

        return ['pourcentage' => $pourcentage, 'montant' => $montantRemise];
    }

    public function compterSejoursTermines(string $email, string $jour): int {
        $sql = " SELECT COUNT(*) AS total FROM reservation 
                    WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
                    AND statut = 'CONFIRMEE'
                    AND depart <= :jour";

        $resultat = $this->query($sql, [
            'email' => $email,
            'jour' => $jour
        ])->fetch();

        return (int) $resultat['total'];
        return (int) $resultat['total'];
    }

    public function calculerTaxe(int $adultes, int $nombreNuits): int {
        $nuitsTaxables = min($nombreNuits, 7);
        $taxe = $adultes * $nuitsTaxables * 2000;

        return $taxe;
    }

    public function calculerAcompte(int $net, string $arrivee, string $jour): int {
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        // 30 % du net
        $acompte = intdiv($net * 30 + 99999, 100000) * 1000;

        return min($acompte, $net);
    }


    private function estHauteSaison(string $nuit): bool {
        $saisonM = new Saison();
        $saison = $saisonM->getSaison($nuit);
        return $saison['label'] === 'Haute';
    }

    public function calculerRemiseFidelite(int $sousTotal, string $email, string $jour, array $nuits): array {
        foreach ($nuits as $nuit) {
            if ($this->estHauteSaison($nuit)) {
                return ['pourcentage' => 0, 'montant' => 0];
            }
        }

        $nombreSejours = $this->compterSejoursTermines($email, $jour);
        $pourcentage = 0;

        if ($nombreSejours >= 5) {
            $pourcentage = 8;
        } elseif ($nombreSejours >= 2) {
            $pourcentage = 5;
        }

        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return ['pourcentage' => $pourcentage, 'montant' => $montant];
    }

    public function choisirRemise(int $sousTotal, array $remiseLongueDuree, array $remiseFidelite): array {
        $pourcentageLongueDuree = $remiseLongueDuree['pourcentage'];
        $pourcentageFidelite = $remiseFidelite['pourcentage'];

        if ($pourcentageLongueDuree >= $pourcentageFidelite) {
            $type = 'longue_duree';
            $pourcentage = $pourcentageLongueDuree;
        } else {
            $type = 'fidelite';
            $pourcentage = $pourcentageFidelite;
        }

        // Arrondi a l'Ar
        $montant = intdiv($sousTotal * $pourcentage + 50, 100);

        return ['type' => $type, 'pourcentage' => $pourcentage, 'montant' => $montant];
    }

    public function weekend(string $nuit) {
        $date = new DateTimeImmutable($nuit);
        $jour = (int) $date->format('N'); // 1 (lundi) à 7 (dimanche)

        $isWeekend = in_array($jour, [5, 6], true);
        return $isWeekend ? 120 : 100;
    }

    public function getPrixNuit(string $nuit, $prixBase) {
        $saisonM = new Saison();
        $saison = $saisonM->getSaison($nuit);
        $prixSaison = $saison['pourcentage'];
        $prixWeekend = $this->weekend($nuit);
        $amount = ($prixBase * $prixSaison * $prixWeekend) / 10000;
        return (int) round($amount, 0, PHP_ROUND_HALF_UP);
    }

    public function calculerSejour(int $prixBase, string $arrivee, string $depart, int $adultes, string $email, string $jour): array {
        $nuits = Dates::nuits($arrivee, $depart);
        $detail = [];
        $sousTotal = 0;
        foreach ($nuits as $nuit) {
            $prix = $this->getPrixNuit($nuit, $prixBase);
            $detail[] = ['nuit' => $nuit, 'prix' => $prix];
            $sousTotal += $prix;
        }

        $longueDuree = $this->calculerRemiseLongueDuree($sousTotal, count($nuits));
        $fidelite = $this->calculerRemiseFidelite($sousTotal, $email, $jour, $nuits);
        $remise = $this->choisirRemise($sousTotal, $longueDuree, $fidelite);
        $net = $sousTotal - $remise['montant'];
        $taxe = $this->calculerTaxe($adultes, count($nuits));

        return [
            'nuits' => count($nuits), 'detail' => $detail,
            'sous_total' => $sousTotal, 'remise' => $remise,
            'net' => $net, 'taxe' => $taxe,
            'acompte' => $this->calculerAcompte($net, $arrivee, $jour),
        ];
    }
}
