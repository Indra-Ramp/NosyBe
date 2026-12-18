<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\model\Tarification;
use Bungalows\model\Sejour;
use Bungalows\Dates;

$tarification = new Tarification();
$sejour = new Sejour();
$cas = [
    ['A', 180000, '2027-02-04', '2027-02-07', '', 2, '2026-12-18', [3, 612000, 'longue_duree', 0, 0, 612000, 12000, 184000], 1],
    ['B', 180000, '2027-02-08', '2027-02-15', '', 2, '2026-12-18', [7, 1332000, 'longue_duree', 10, 133200, 1198800, 28000, 360000], 1],
    ['C', 180000, '2027-02-08', '2027-02-15', 'faly@exemple.mg', 2, '2026-12-18', [7, 1332000, 'longue_duree', 10, 133200, 1198800, 28000, 360000], 1],
    ['D', 180000, '2027-02-08', '2027-02-13', 'faly@exemple.mg', 3, '2026-12-18', [5, 936000, 'fidelite', 8, 74880, 861120, 30000, 259000], 1],
    ['D2', 180000, '2027-02-08', '2027-02-13', 'rakoto@exemple.mg', 2, '2026-12-18', [5, 936000, 'fidelite', 5, 46800, 889200, 20000, 267000], 1],
    ['E', 180000, '2027-07-13', '2027-07-18', 'faly@exemple.mg', 2, '2026-12-18', [5, 1350000, 'longue_duree', 0, 0, 1350000, 20000, 405000], 3],
    ['F', 250000, '2027-03-01', '2027-03-15', '', 2, '2026-12-18', [14, 3700000, 'longue_duree', 15, 555000, 3145000, 28000, 944000], 1],
    ['G', 250000, '2027-03-01', '2027-03-11', '', 2, '2027-02-26', [10, 2600000, 'longue_duree', 10, 260000, 2340000, 28000, 2340000], 1],
    ['H', 180000, '2027-12-28', '2028-01-03', '', 2, '2026-12-18', [6, 1728000, 'longue_duree', 0, 0, 1728000, 24000, 519000], 5],
];

printf("%-3s | %5s | %12s | %19s | %12s | %10s | %10s | %10s | %10s\n", 'Cas', 'Nuits', 'Sous-total', 'Remise (type, %)', 'Net', 'Taxe', 'Acompte', 'Résultat', '');
foreach ($cas as [$nom, $base, $arrivee, $depart, $email, $adultes, $jour, $attendu, $minimumAttendu]) {
    [$nuitsAtt, $sousTotalAtt, $remiseTypeAtt, $remisePctAtt, $remiseAtt, $netAtt, $taxeAtt, $acompteAtt] = $attendu;
    $devis = $tarification->calculerSejour($base, $arrivee, $depart, $adultes, $email, $jour);
    $obtenu = [
        $devis['nuits'], $devis['sous_total'], $devis['remise']['type'],
        $devis['remise']['pourcentage'], $devis['remise']['montant'],
        $devis['net'], $devis['taxe'], $devis['acompte'],
    ];
    $ok = $obtenu === $attendu;
    $minimum = $sejour->getSejourMin(Dates::nuits($arrivee, $depart));
    $sejourValide = $minimum === $minimumAttendu && $devis['nuits'] >= $minimum;
    $ok = $ok && $sejourValide;
    printf("%-3s | %5d | %12d | %s %d%% : %d | %12d | %10d | %10d | %10s\n",
        $nom, $devis['nuits'], $devis['sous_total'], $devis['remise']['type'],
        $devis['remise']['pourcentage'], $devis['remise']['montant'], $devis['net'],
        $devis['taxe'], $devis['acompte'], $ok ? 'OK' : 'ÉCHEC');
    foreach ($devis['detail'] as $ligne) {
        printf("    %s : %d Ar\n", $ligne['nuit'], $ligne['prix']);
    }
    printf("    Séjour minimal en table : %d nuit(s) — %s\n", $minimum, $sejourValide ? 'respecté' : 'NON respecté');
    if (!$ok) {
        printf("    Attendu: %s\n    Obtenu : %s\n", json_encode($attendu), json_encode($obtenu));
    }
}
