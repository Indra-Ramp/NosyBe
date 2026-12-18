<?php

namespace Bungalows\controllers;

use Bungalows\model\Reservation;
use Flight;

class ReservationController {
    public static function devis() {
        // Ity no ampiasaina amin'ilay formulaire
        ReservationController::devisMoi();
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
        if($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
        }
        $message = $model->validerCapacite($data);
        if($message !== null) {
            HomeController::page(['message' => ['type' => 'erreur', 'texte' => $message], 'saisie' => $data]);
        }
    }
}
