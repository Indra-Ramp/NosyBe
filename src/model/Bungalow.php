<?php

    namespace Bungalows\model;

    class Bungalow extends BaseModel {
        public function all() {
            return $this->query("SELECT * FROM bungalow ORDER BY id")->fetchAll();
        }
    }

?>