<?php
use App\Controllers\FormController;
use App\Controllers\ListController;
use App\Controllers\SalaireController;

use flight\Engine;
use flight\net\Router;


/** 
 * @var Router $router 
 * @var Engine $app
 */


Flight::route('GET /', [ FormController::class, 'affForm' ]);
Flight::route('POST /intervention', [FormController::class, 'insert_intervention']);
Flight::route('GET /listeTraitement(/@date)', [ListController::class, 'affListe']);
Flight::route('GET /salaires', [SalaireController::class, 'affSalaireJournalier']);
Flight::route('GET /salaires/pourcentages', [SalaireController::class, 'affFormRegle']);
Flight::route('POST /salaires/pourcentages', [SalaireController::class, 'update_pourcentages']);
