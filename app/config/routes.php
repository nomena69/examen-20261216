<?php
use App\Controllers\FormController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */


Flight::route('GET /', [ FormController::class, 'affForm' ]);
Flight::route('POST /intervention', [FormController::class, 'insert_intervention']);