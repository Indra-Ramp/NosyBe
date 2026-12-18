<?php
    
    namespace Bungalows\model;

    class Tarification extends BaseModel{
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
        }

        private function estHauteSaison(string $nuit): bool{
            $moisJour = substr($nuit, 5);

            return ($moisJour >= '07-15' && $moisJour <= '09-15') 
                    || ($moisJour >= '12-15' || $moisJour <= '01-05');
        }

        public function calculerRemiseFidelite(int $sousTotal, string $email, string $jour, array $nuits): array {
            foreach ($nuits as $nuit) {
                if ($this->estHauteSaison($nuit)) {
                    return ['pourcentage' => 0, 'montant' => 0];
                }
            }

            $nombreSejours = $this->compterSejoursTermines($email,$jour);
            $pourcentage = 0;

            if ($nombreSejours >= 5) {
                $pourcentage = 8;
            } elseif ($nombreSejours >= 2) {
                $pourcentage = 5;
            }

            $montant = intdiv($sousTotal * $pourcentage + 50, 100);

            return ['pourcentage' => $pourcentage, 'montant' => $montant];
        }
    }
?>