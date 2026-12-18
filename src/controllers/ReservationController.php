<?php

namespace Bungalows\controllers;

use Flight;

class ReservationController {
    public function devis() {
        // Ity no ampiasaina amin'ilay formulaire
        $this->devisMoi();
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

    private function devisMoi() {
        var_dump($this->demande());
    }
}
