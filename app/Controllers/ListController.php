<?php

namespace App\Controllers;

use App\Models\ListModel;
use Flight;
use flight\Engine;

class ListController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function affListe($date = null)
    {
        $dateFiltre = $_GET['date'] ?? $date;

        $model = new ListModel(Flight::db());
        Flight::render('liste', [
            'listeParJour' => $model->findListParJour($dateFiltre),
            'dateFiltre' => $dateFiltre,
        ]);
    }
}