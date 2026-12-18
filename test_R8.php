
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;

$tarification = new Tarification();

// TEST 1 : 1 adulte, 3 nuits
echo "\nTEST 1 : 1 adulte, 3 nuits\n";

$resultat1 = $tarification->calculerTaxe(1, 3);

echo "Taxe : " . $resultat1 . " Ar\n";


// TEST 2 : 2 adultes, 5 nuits
echo "\nTEST 2 : 2 adultes, 5 nuits\n";

$resultat2 = $tarification->calculerTaxe(2, 5);

echo "Taxe : " . $resultat2 . " Ar\n";


// TEST 3 : 2 adultes, 7 nuits
echo "\nTEST 3 : 2 adultes, 7 nuits\n";

$resultat3 = $tarification->calculerTaxe(2, 7);

echo "Taxe : " . $resultat3 . " Ar\n";


// TEST 4 : 2 adultes, 10 nuits
echo "\nTEST 4 : 2 adultes, 10 nuits\n";

$resultat4 = $tarification->calculerTaxe(2, 10);

echo "Taxe : " . $resultat4 . " Ar\n";


// TEST 5 : 4 adultes, 10 nuits
echo "\nTEST 5 : 4 adultes, 10 nuits\n";

$resultat5 = $tarification->calculerTaxe(4, 10);

echo "Taxe : " . $resultat5 . " Ar\n";
?>