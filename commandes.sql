CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    surface_ha DECIMAL(8, 2) NOT NULL
);

CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTOINCREMENT,
    modele VARCHAR(100) NOT NULL,
    recette_minimum DECIMAL(12, 2) NOT NULL
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    id_chauffeur INTEGER NOT NULL,
    id_parcelle INTEGER NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    montant_recette DECIMAL(12, 2) NOT NULL,
    montant_gasoil DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur),
    FOREIGN KEY (id_chauffeur) REFERENCES chauffeur(id_chauffeur),
    FOREIGN KEY (id_parcelle) REFERENCES parcelle(id_parcelle)
);

CREATE TABLE panne_tracteur (
    id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    motif VARCHAR(255),
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
);

CREATE TABLE regle_salaire (
    id_regle INTEGER PRIMARY KEY AUTOINCREMENT,
    taux_haut DECIMAL(5, 2) NOT NULL,
    taux_bas DECIMAL(5, 2) NOT NULL,
    date_debut_effet DATE NOT NULL,
    date_fin_effet DATE
);


