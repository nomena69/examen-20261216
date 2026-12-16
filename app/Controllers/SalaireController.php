<?php

namespace app\controllers;

use App\Models\SalaireModel;
use Flight;

class SalaireController
{
    public function affSalaireJournalier()
    {
        $model = new SalaireModel(Flight::db());

        Flight::render('salaires', [
            'lignes' => $model->getSalairesJournaliers(),
        ]);
    }

    public function affFormRegle()
    {
        $model = new SalaireModel(Flight::db());

        Flight::render('regle_salaire', [
            'regle' => $model->getRegleSalaire(),
        ]);
    }

    public function update_pourcentages()
    {
        $model = new SalaireModel(Flight::db());
        $model->updatePourcentages();

        Flight::redirect('/salaires');
    }
}
