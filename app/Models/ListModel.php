<?php

namespace App\Models;

use PDO;

class ListModel
{
    public function __construct(private PDO $db) {}

    public function findListParJour($date = null)
    {
        $sql = "SELECT
                DATE(date_debut) AS date,
                modele AS tracteur,
                nom,
                prenom,
                SUM(surface_ha) AS hectares_travailles,
                SUM(montant_recette) AS montant_recette,
                SUM(montant_gasoil) AS montant_gasoil
            FROM vue_intervention WHERE 1=1 ";

        if (!empty($date)) {
            $sql .= " AND DATE(date_debut) = '" . $date . "'";
        }

        $sql .= " GROUP BY DATE(date_debut), modele, nom, prenom
            ORDER BY DATE(date_debut) ASC, nom ASC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}