<?php
    
    namespace Bungalows\model;

    class Tarification{
        public function calculerRemiseLongueDuree(
            int $sousTotal,
            int $nombreNuits
        ): array {

            // 1. Déterminer le pourcentage de remise
            $pourcentage = 0;

            if ($nombreNuits >= 14) {
                $pourcentage = 15;
            } elseif ($nombreNuits >= 7) {
                $pourcentage = 10;
            }

            // 2. Calculer le montant de la remise
            $montantRemise = intdiv(
                $sousTotal * $pourcentage + 50,
                100
            );

            // 3. Retourner les résultats
            return [
                'pourcentage' => $pourcentage,
                'montant' => $montantRemise
            ];
        }
    }
?>