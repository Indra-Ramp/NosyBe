<?php

    namespace Bungalows\model;

    class Reservation extends BaseModel {
        public function all() {
            return $this->query("SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id")->fetchAll();
        }
    }

?>