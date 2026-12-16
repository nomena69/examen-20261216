<?php
use App\Controllers\FormController;
use flight\Engine;
use flight\net\Router;
use Flight;

/** 
 * @var Router $router 
 * @var Engine $app
 */

Flight::route('GET /', [ FormController::class, 'affForm' ]);
