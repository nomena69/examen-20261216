<?php
use App\Controllers\FormController;
use App\Controllers\ListController;

use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */


Flight::route('GET /', [ FormController::class, 'affForm' ]);
Flight::route('POST /intervention', [FormController::class, 'insert_intervention']);
Flight::route('GET /listeTraitement(/@date)', [ListController::class, 'affListe']);
