<?php

namespace Bungalows\controllers;

use Bungalows\controllers\HomeController;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Flight;

class ReservationController {
    public static function devis() {
        // Ity no ampiasaina amin'ilay formulaire
        $demande = ReservationController::demande();

        // ReservationController::traiterDevis($demande);
        // $erreurs = [];
        $lignes = [];
        $reservable = false;
        $reservation = new Reservation();

        $data = ReservationController::demande();
        $model = new Reservation();
        $message = $model->validerDate($data);
        // echo $message;
        if ($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        }
        $message = $model->validerCapacite($data);
        if ($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        }
        if ($reservation->validerDate($demande) !== null) {
            $message = "Veuillez fournir un bungalow et des dates valides.";
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        } elseif (!ReservationController::bungalowExiste($demande['id_bungalow'])) {
            $message = "Le bungalow demandé n'existe pas.";
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        } elseif (!ReservationController::estDisponible($demande)) {
            $message = "Ce bungalow est indisponible pour cette période.";
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        }
        $reservable = true;
        $lignes[] = ['Disponibilité', 'Bungalow disponible'];
        $message = $model->validerSejourMin($data);
        if ($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
            return;
        }

        $home = new HomeController();
        $home->page([
            'saisie' => $demande,
            'jour' => $home->jourDuFormulaire(),
            'resultat' => [
                'lignes' => $lignes,
                'detail' => [],
                'reservable' => $reservable
            ],
            'message' => ['type' => 'ok', 'texte' => 'Demande acceptable']
        ]);
        // ReservationController::devisMoi();
    }

    /** Lit les champs du formulaire de demande de séjour. */
    public static function demande(): array {
        $d = Flight::request()->data;
        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    private static function devisMoi() {
        $data = ReservationController::demande();
        $model = new Reservation();
        $message = $model->validerDate($data);
        // echo $message;
        if ($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
        }
        $message = $model->validerCapacite($data);
        if ($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
        }
    }

    private static function bungalowExiste(int $id): bool {
        foreach ((new Bungalow())->all() as $bungalow) {
            if ((int) $bungalow['id'] === $id) {
                return true;
            }
        }

        return false;
    }

    private static function estDisponible(array $demande): bool {
        return (new Reservation())->estDisponible(
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart']
        );
    }

    public static function traiterDevis(array $demande): void {
        $erreurs = [];
        $lignes = [];
        $reservable = false;
        $reservation = new Reservation();

        if ($reservation->validerDate($demande) !== null) {
            $erreurs[] = "Veuillez fournir un bungalow et des dates valides.";
        } elseif (!ReservationController::bungalowExiste($demande['id_bungalow'])) {
            $erreurs[] = "Le bungalow demandé n'existe pas.";
        } elseif (!ReservationController::estDisponible($demande)) {
            $erreurs[] = "Ce bungalow est indisponible pour cette période.";
        } else {
            $reservable = true;
            $lignes[] = ['Disponibilité', 'Bungalow disponible'];
        }

        $home = new HomeController();
        $home->page([
            'saisie' => $demande,
            'jour' => $home->jourDuFormulaire(),
            'resultat' => [
                'erreurs' => $erreurs,
                'lignes' => $lignes,
                'detail' => [],
                'reservable' => $reservable
            ],
            'message' => null
        ]);
    }
}
