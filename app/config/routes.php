<?php

use Bungalows\controllers\HomeController;
use Bungalows\controllers\ReservationController;

    Flight::router()->get('/', [HomeController::class, 'page']);
    Flight::router()->post('/devis', [ReservationController::class, 'devis']);

?>