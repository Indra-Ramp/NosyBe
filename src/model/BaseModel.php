<?php

namespace Bungalows\model;

use Bungalows\Base;
use PDO;

class BaseModel {
    protected PDO $db;

    public function __construct() {
        $this->db = Base::ouvrir();
    }

    public function query(string $query, $params = []) {
        $stm = $this->db->prepare($query);
        $stm->execute($params);
        return $stm;
    }

    protected function lastInsertId(): int {
        return (int) $this->db->lastInsertId();
    }
}

