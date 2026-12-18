
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;

$tarification = new Tarification();

// TEST 1 : 5 nuits
$resultat1 = $tarification->calculerRemiseLongueDuree(
    500000,
    5
);

echo "TEST 1 : ";
print_r($resultat1);


// TEST 2 : 7 nuits
$resultat2 = $tarification->calculerRemiseLongueDuree(
    700000,
    7
);

echo "TEST 2 : ";
print_r($resultat2);


// TEST 3 : 14 nuits
$resultat3 = $tarification->calculerRemiseLongueDuree(
    1400000,
    14
);

echo "TEST 3 : ";
print_r($resultat3);

