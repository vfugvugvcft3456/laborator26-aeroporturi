<?php
use Slim\Views\PhpRenderer;
use App\Controllers\AeroporturiController;

return function ($app) {
   
    $renderer = new PhpRenderer(__DIR__ . '/../views');


    $aeroporturiController = new AeroporturiController($renderer);

    $app->get('/aeroporturi', [$aeroporturiController, 'index']);

   
    $app->get('/', function ($request, $response) {
        return $response
            ->withHeader('Location', '/aeroporturi')
            ->withStatus(302);
    });
};