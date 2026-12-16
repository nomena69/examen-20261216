<?php
use App\Controllers\FormController;
use App\Controllers\SalaireController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */


Flight::route('GET /', [ FormController::class, 'affForm' ]);
Flight::route('POST /intervention', [FormController::class, 'insert_intervention']);
Flight::route('GET /salaires', [SalaireController::class, 'affSalaireJournalier']);
Flight::route('GET /salaires/pourcentages', [SalaireController::class, 'affFormRegle']);
Flight::route('POST /salaires/pourcentages', [SalaireController::class, 'update_pourcentages']);