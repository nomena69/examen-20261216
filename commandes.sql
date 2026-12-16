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



