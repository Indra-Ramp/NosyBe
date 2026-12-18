<?php

namespace Bungalows\model;

class Sejour extends BaseModel {
    public function getSejourMin(array $nuits): int {
        $nuitFirst = $nuits[0];
        $nuitLast = $nuits[count($nuits) - 1];
        $sql = "WITH RECURSIVE annees(an) AS (
                    SELECT CAST(strftime('%Y', :first) AS INTEGER)
                    UNION ALL
                    SELECT an + 1
                    FROM annees
                    WHERE an < CAST(strftime('%Y', :last) AS INTEGER)
                ),
                plages_projetees AS (
                    SELECT
                        s.min,
                        date(printf('%04d-%s', a.an, s.date1)) AS d1,
                        date(printf('%04d-%s', a.an, s.date2)) AS d2
                    FROM sejour_min s
                    CROSS JOIN annees a
                )
                SELECT COALESCE(MAX(min), 1) AS min
                FROM plages_projetees
                WHERE d1 <= date(:last)
                AND d2 >= date(:first)";
        $sejour = $this->query($sql, [
            'last' => $nuitLast,
            'first' => $nuitFirst
        ])->fetch();
        return $sejour['min'];
    }
}
