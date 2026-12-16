<?php

namespace App\Controllers;

use flight\Engine;
use Flight;

class FormController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function affForm() {
		Flight::render('accueil');
	}



}