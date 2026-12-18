
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;

$tarification = new Tarification();

$jour = '2026-12-18';

// TEST 1 : Arrivée dans 10 jours
echo "\nTEST 1 : Arrivée dans 10 jours\n";

$resultat1 = $tarification->calculerAcompte(
    500000,
    '2026-12-28',
    $jour
);

echo "Acompte : " . $resultat1 . " Ar\n";


// TEST 2 : Arrivée dans exactement 7 jours
echo "\nTEST 2 : Arrivée dans 7 jours\n";

$resultat2 = $tarification->calculerAcompte(
    500000,
    '2026-12-25',
    $jour
);

echo "Acompte : " . $resultat2 . " Ar\n";


// TEST 3 : Arrivée dans 5 jours
echo "\nTEST 3 : Arrivée dans 5 jours\n";

$resultat3 = $tarification->calculerAcompte(
    500000,
    '2026-12-23',
    $jour
);

echo "Acompte : " . $resultat3 . " Ar\n";


// TEST 4 : Vérification de l'arrondi supérieur
echo "\nTEST 4 : Arrondi supérieur\n";

$resultat4 = $tarification->calculerAcompte(
    555555,
    '2026-12-28',
    $jour
);

echo "Acompte : " . $resultat4 . " Ar\n";


// TEST 5 : Vérification du plafond
echo "\nTEST 5 : Vérification du plafond\n";

$resultat5 = $tarification->calculerAcompte(
    1000,
    '2026-12-28',
    $jour
);

echo "Acompte : " . $resultat5 . " Ar\n";
?>