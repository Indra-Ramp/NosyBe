<?php

namespace Bungalows\model;

class Saison extends BaseModel {
    public function getSaison(string $nuit) {
        $sql = "SELECT s.pourcentage, s.label, s.id
        FROM date_saison ds
        JOIN saison s ON s.id = ds.id_saison
        WHERE strftime('%m-%d', :nuit) BETWEEN ds.date1 AND ds.date2
        LIMIT 1";
        $row = $this->query($sql, ['nuit' => $nuit])->fetch();
        return $row ?: ['pourcentage' => 100, 'label' => 'Basse', 'id' => '1'];
    }
}
