<?php

    namespace Bungalows\model;

    class Bungalow extends BaseModel {
        public function all() {
            return $this->query("SELECT * FROM bungalow ORDER BY id")->fetchAll();
        }

        public function find(int $id) {
            $row = $this->query("SELECT * FROM bungalow WHERE id = :id", ['id' => $id])->fetch();
            return $row ?: null;
        }
    }

?>