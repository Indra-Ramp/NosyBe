<?php

use Bungalows\controllers\HomeController;

    Flight::router()->get('/', [HomeController::class, 'page']);

?>