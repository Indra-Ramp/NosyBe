<?php

namespace Bungalows\model;

class Saison extends BaseModel {
    public function getPourcentage(string $nuit) {
        $sql = "SELECT s.pourcentage
        FROM date_saison ds
        JOIN saison s ON s.id = ds.id_saison
        WHERE strftime('%m-%d', :nuit) BETWEEN ds.date1 AND ds.date2
        LIMIT 1";
        return $this->query($sql, ['nuit' => $nuit]);
    }
}
