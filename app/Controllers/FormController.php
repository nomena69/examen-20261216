<?php

namespace App\Controllers;

use flight\Engine;
use App\Models\InterventionModel;
use Flight;

class FormController
{
    public function affForm()
    {
        Flight::render('accueil');
    }

    public function insert_intervention()
    {
        $model = new InterventionModel(Flight::db());
        $data = Flight::request()->data;

        $id_tracteur = $data->id_tracteur;
        $id_chauffeur = $data->id_chauffeur;
        $id_parcelle = $data->id_parcelle;
        $date_debut = str_replace('T', ' ', $data->date_debut) . ':00';
        $date_fin = str_replace('T', ' ', $data->date_fin) . ':00';
        $montant_recette = $data->montant_recette;
        $montant_gasoil = $data->montant_gasoil;

        $model->insert_intervention(
            $id_tracteur,
            $id_chauffeur,
            $id_parcelle,
            $date_debut,
            $date_fin,
            $montant_recette,
            $montant_gasoil
        );

        Flight::redirect('/');
    }
}