<?php

namespace app\models;

use Flight;

class InterventionModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }


    public function insert_intervention($id_tracteur, $id_chauffeur, $id_parcelle, $date_debut, $date_fin, $montant_recette, $montant_gasoil)
    {
        $st = $this->db->prepare('INSERT INTO intervention (id_tracteur, id_chauffeur, id_parcelle, date_debut, date_fin, montant_recette, montant_gasoil) VALUES (?, ?, ?, ?, ?, ?, ?)');
        return $st->execute([$id_tracteur, $id_chauffeur, $id_parcelle, $date_debut, $date_fin, $montant_recette, $montant_gasoil]);
    }
}
