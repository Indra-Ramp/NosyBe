
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;

$tarification = new Tarification();

$sousTotal = 1000000;

// TEST 1 : Longue durée supérieure
echo "\nTEST 1 : Longue durée supérieure\n";

$resultat1 = $tarification->choisirRemise(
    $sousTotal,
    ['pourcentage' => 15, 'montant' => 150000],
    ['pourcentage' => 8, 'montant' => 80000]
);

print_r($resultat1);


// TEST 2 : Fidélité supérieure
echo "\nTEST 2 : Fidélité supérieure\n";

$resultat2 = $tarification->choisirRemise(
    $sousTotal,
    ['pourcentage' => 5, 'montant' => 50000],
    ['pourcentage' => 8, 'montant' => 80000]
);

print_r($resultat2);


// TEST 3 : Égalité des pourcentages
echo "\nTEST 3 : Égalité\n";

$resultat3 = $tarification->choisirRemise(
    $sousTotal,
    ['pourcentage' => 10, 'montant' => 100000],
    ['pourcentage' => 10, 'montant' => 100000]
);

print_r($resultat3);


// TEST 4 : Aucune remise
echo "\nTEST 4 : Aucune remise\n";

$resultat4 = $tarification->choisirRemise(
    $sousTotal,
    ['pourcentage' => 0, 'montant' => 0],
    ['pourcentage' => 0, 'montant' => 0]
);

print_r($resultat4);

?>