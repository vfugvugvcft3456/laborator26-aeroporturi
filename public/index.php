<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/database.php'; 

use Slim\Factory\AppFactory;

$app = AppFactory::create();


(require __DIR__ . '/../app/routes.php')($app);

$app->run();
