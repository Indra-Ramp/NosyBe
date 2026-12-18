
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;

$tarification = new Tarification();

$jour = '2026-12-18';

// TEST 1 : Client Faly (5 séjours terminés)
echo "TEST 1 : Faly\n";

$resultat1 = $tarification->calculerRemiseFidelite(
    936000,
    'Faly@exemple.mg',
    $jour,
    [
        '2027-02-08',
        '2027-02-09',
        '2027-02-10',
        '2027-02-11',
        '2027-02-12'
    ]
);

print_r($resultat1);


// TEST 2 : Client Rakoto (2 séjours terminés)
echo "\nTEST 2 : Rakoto\n";

$resultat2 = $tarification->calculerRemiseFidelite(
    936000,
    ' rakoto@exemple.mg ',
    $jour,
    [
        '2027-02-08',
        '2027-02-09',
        '2027-02-10',
        '2027-02-11',
        '2027-02-12'
    ]
);

print_r($resultat2);


// TEST 3 : Client inconnu (0 séjour terminé)
echo "\nTEST 3 : Client inconnu\n";

$resultat3 = $tarification->calculerRemiseFidelite(
    936000,
    'inconnu@exemple.mg',
    $jour,
    [
        '2027-02-08',
        '2027-02-09',
        '2027-02-10',
        '2027-02-11',
        '2027-02-12'
    ]
);

print_r($resultat3);


// TEST 4 : Séjour en haute saison
echo "\nTEST 4 : Haute saison\n";

$resultat4 = $tarification->calculerRemiseFidelite(
    1350000,
    'faly@exemple.mg',
    $jour,
    [
        '2027-07-13',
        '2027-07-14',
        '2027-07-15',
        '2027-07-16',
        '2027-07-17'
    ]
);

print_r($resultat4);
?>