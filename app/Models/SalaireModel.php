<?php

namespace app\models;

use Flight;

class SalaireModel
{
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getSalairesJournaliers(){
        $sql = "SELECT
                    date(date_debut) as date_debut,
                    nom,
                    prenom,
                    tracteur.modele as modele,
                    SUM(montant_recette),
                    recette_minimum,
                    CASE
                        WHEN SUM(montant_recette) >= recette_minimum
                            THEN SUM(montant_recette) * taux_haut / 100.0
                        ELSE SUM(montant_recette) * taux_bas / 100.0
                    END as salaire
                FROM vue_intervention
                JOIN tracteur ON tracteur.id_tracteur = vue_intervention.id_tracteur
                JOIN regle_salaire
                    ON date(date_debut) >= date_debut_effet
                   AND (date_fin_effet IS NULL OR date(date_debut) <= date_fin_effet)
                GROUP BY date(date_debut), id_chauffeur, nom, prenom, vue_intervention.id_tracteur, tracteur.modele, recette_minimum, taux_haut, taux_bas
                ORDER BY date(date_debut), nom";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getRegleSalaire(){
        $stmt = $this->db->query("SELECT * FROM regle_salaire LIMIT 1");
        return $stmt->fetch();
    }

    public function fermerRegleActuelle($date_debut_nouvelle_regle){
        $st = $this->db->prepare(
            "UPDATE regle_salaire
             SET date_fin_effet = ?
             WHERE date_fin_effet IS NULL"
        );
        return $st->execute([$date_debut_nouvelle_regle]);
    }

    public function updatePourcentages(){
        $data = Flight::request()->data;

        $taux_bas = $data->taux_bas;
        $taux_haut = $data->taux_haut;
        $date_debut_effet = $data->date_debut_effet;
        $date_fin_effet = $data->date_fin_effet !== '' ? $data->date_fin_effet : null;

        $this->fermerRegleActuelle($date_debut_effet);

        $st = $this->db->prepare(
            "INSERT INTO regle_salaire (taux_bas, taux_haut, date_debut_effet, date_fin_effet)
             VALUES (?, ?, ?, ?)"
        );
        return $st->execute([$taux_bas, $taux_haut, $date_debut_effet, $date_fin_effet]);
    }
}
