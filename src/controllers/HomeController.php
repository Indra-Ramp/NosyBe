<?php

namespace Bungalows\controllers;

use Bungalows\Base;
use Bungalows\model\Bungalow;
use Bungalows\model\Reservation;
use Flight;

class HomeController {
    public function page(array $extra = []): void {
        $model = new Bungalow();
        $reservation = new Reservation();
        Flight::render('accueil', $extra + [
            'bungalows' => $model->all(),
            'reservations' => $reservation->all(),
            'jour' => $this->jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    public function demande(): array {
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

    /** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
    public function jourDuFormulaire(): string {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }
}
