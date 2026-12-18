<?php

namespace Bungalows\controllers;

use Bungalows\Base;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Flight;

class HomeController {
    public static function page(array $extra = []): void {
        $model = new Bungalow();
        $reservation = new Reservation();
        Flight::render('accueil', $extra + [
            'bungalows' => $model->all(),
            'reservations' => $reservation->all(),
            'jour' => HomeController::jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
    public static function jourDuFormulaire(): string {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }
}
