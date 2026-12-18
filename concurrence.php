<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\model\Reservation;

$chemin = __DIR__ . '/data/bungalows.sqlite';
$db = Base::ouvrir();
$db->exec("DELETE FROM reservation WHERE email LIKE 'concurrence-%@exemple.mg'");

printf("Base utilisée : %s\n\n", $chemin);

// (a) Vérification puis insertion sans verrou sur deux connexions distinctes.
$pdoA = new PDO('sqlite:' . $chemin);
$pdoB = new PDO('sqlite:' . $chemin);
foreach ([$pdoA, $pdoB] as $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_TIMEOUT, 5000);
}

$arrivee = '2029-06-10';
$depart = '2029-06-12';

$verifier = static function (PDO $pdo) use ($arrivee, $depart): bool {
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1
           AND statut = 'CONFIRMEE'
           AND arrivee < :depart
           AND depart > :arrivee"
    );
    $stmt->execute(['depart' => $depart, 'arrivee' => $arrivee]);
    return (int) $stmt->fetchColumn() === 0;
};

$insert = static function (PDO $pdo, string $email) use ($arrivee, $depart): void {
    $stmt = $pdo->prepare(
        'INSERT INTO reservation
         (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut,
          net, taxe, verse, cree_le)
         VALUES (1, :nom, :email, :arrivee, :depart, 2, 0, \'CONFIRMEE\',
                 240000, 8000, 72000, \'2026-12-18\')'
    );
    $stmt->execute([
        'nom' => $email,
        'email' => $email,
        'arrivee' => $arrivee,
        'depart' => $depart,
    ]);
};

$db->exec("DELETE FROM reservation WHERE email LIKE 'concurrence-%@exemple.mg'");

$libreA = $verifier($pdoA);
usleep(300000);
$libreB = $verifier($pdoB);

printf("(a) Sans verrou\n");
printf("    Connexion A vérifie : %s\n", $libreA ? 'libre' : 'occupée');
printf("    Connexion B vérifie : %s\n", $libreB ? 'libre' : 'occupée');

if ($libreA) {
    $insert($pdoA, 'concurrence-a@exemple.mg');
}
if ($libreB) {
    $insert($pdoB, 'concurrence-b@exemple.mg');
}

$stmt = $db->prepare(
    "SELECT COUNT(*) FROM reservation
     WHERE id_bungalow = 1 AND statut = 'CONFIRMEE'
       AND arrivee < :depart AND depart > :arrivee"
);
$stmt->execute(['depart' => $depart, 'arrivee' => $arrivee]);
printf("    Résultat : %d réservations confirmées ont été insérées\n\n", (int) $stmt->fetchColumn());

$db->exec("DELETE FROM reservation WHERE email LIKE 'concurrence-%@exemple.mg'");

// (b) Première insertion protégée, puis seconde demande via Reservation::reserver().
printf("(b) Avec Reservation::reserver() + BEGIN IMMEDIATE\n");

$premiere = new PDO('sqlite:' . $chemin);
$premiere->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$premiere->exec('BEGIN IMMEDIATE');

$stmt = $premiere->prepare(
    'INSERT INTO reservation
     (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut,
      net, taxe, verse, cree_le)
     VALUES (1, :nom, :email, :arrivee, :depart, 2, 0, \'CONFIRMEE\',
             240000, 8000, 72000, \'2026-12-18\')'
);
$stmt->execute([
    'nom' => 'Première concurrence',
    'email' => 'concurrence-premiere@exemple.mg',
    'arrivee' => $arrivee,
    'depart' => $depart,
]);
$premiere->commit();

printf("    Première demande : réservée sous verrou\n");

$demande = [
    'id_bungalow' => 1,
    'nom_client' => 'Deuxième concurrence',
    'email' => 'concurrence-deuxieme@exemple.mg',
    'arrivee' => $arrivee,
    'depart' => $depart,
    'adultes' => 2,
    'enfants' => 0,
];
$devis = ['net' => 240000, 'taxe' => 8000, 'acompte' => 72000];
$issue = (new Reservation())->reserver($demande, $devis, '2026-12-18');

printf(
    "    Seconde demande : %s (%s)\n",
    $issue['ok'] ? 'acceptée' : 'refusée',
    $issue['message']
);

$db = Base::ouvrir();
$db->exec("DELETE FROM reservation WHERE email LIKE 'concurrence-%@exemple.mg'");
