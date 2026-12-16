CREATE TABLE parcelle (
    id_parcelle INTEGER PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    surface_ha DECIMAL(8, 2) NOT NULL
);

CREATE TABLE tracteur (
    id_tracteur INTEGER PRIMARY KEY AUTO_INCREMENT,
    modele VARCHAR(100) NOT NULL,
    recette_minimum DECIMAL(12, 2) NOT NULL
);

CREATE TABLE chauffeur (
    id_chauffeur INTEGER PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

CREATE TABLE intervention (
    id_intervention INTEGER PRIMARY KEY AUTO_INCREMENT,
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
    id_panne INTEGER PRIMARY KEY AUTO_INCREMENT,
    id_tracteur INTEGER NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE,
    motif VARCHAR(255),
    FOREIGN KEY (id_tracteur) REFERENCES tracteur(id_tracteur)
);

CREATE TABLE regle_salaire (
    id_regle INTEGER PRIMARY KEY AUTO_INCREMENT,
    taux_haut DECIMAL(5, 2) NOT NULL,
    taux_bas DECIMAL(5, 2) NOT NULL,
    date_debut_effet DATE NOT NULL,
    date_fin_effet DATE
);


INSERT INTO parcelle (nom, surface_ha) VALUES
('Parcelle Antanety', 3.50),
('Parcelle Vinaninkarena', 5.00),
('Parcelle Betafo', 4.20),
('Parcelle Ambohimiarivo', 2.80),
('Parcelle Sahatsiho', 6.00);

INSERT INTO tracteur (modele, recette_minimum) VALUES
('Massey Ferguson 240', 80000.00),
('John Deere 5055E', 100000.00),
('New Holland TD5.85', 90000.00),
('Kubota M7060', 95000.00);

INSERT INTO chauffeur (nom, prenom) VALUES
('Rakotomalala', 'Hery'),
('Rasolofo', 'Nadia'),
('Randrianarisoa', 'Tiana'),
('Rajaonarison', 'Mamy');

INSERT INTO intervention (id_tracteur, id_chauffeur, id_parcelle, date_debut, date_fin, montant_recette, montant_gasoil) VALUES
(1, 1, 1, '2026-12-01 07:30:00', '2026-12-01 10:00:00', 55000.00, 14000.00),
(1, 1, 4, '2026-12-01 11:00:00', '2026-12-01 13:30:00', 45000.00, 11000.00),
(2, 2, 2, '2026-12-01 08:00:00', '2026-12-01 12:00:00', 110000.00, 26000.00),
(3, 3, 3, '2026-12-01 09:00:00', '2026-12-01 12:30:00', 70000.00, 18000.00),

(3, 1, 5, '2026-12-02 07:00:00', '2026-12-02 10:30:00', 95000.00, 22000.00),
(3, 1, 1, '2026-12-02 13:30:00', '2026-12-02 16:00:00', 50000.00, 12500.00),
(1, 2, 2, '2026-12-02 08:30:00', '2026-12-02 12:00:00', 85000.00, 20000.00),
(4, 4, 3, '2026-12-02 09:00:00', '2026-12-02 13:00:00', 105000.00, 24000.00),

(1, 3, 4, '2026-12-03 08:00:00', '2026-12-03 10:30:00', 40000.00, 10000.00),
(2, 1, 5, '2026-12-03 07:30:00', '2026-12-03 11:30:00', 120000.00, 28000.00),
(4, 4, 1, '2026-12-03 13:00:00', '2026-12-03 16:30:00', 60000.00, 15000.00);

INSERT INTO regle_salaire (taux_haut, taux_bas, date_debut_effet, date_fin_effet) VALUES
(20.00, 6.00, '2026-01-01', '2026-12-02');

INSERT INTO regle_salaire (taux_haut, taux_bas, date_debut_effet, date_fin_effet) VALUES
(22.00, 7.00, '2026-12-03', NULL);

CREATE OR REPLACE VIEW vue_intervention AS
SELECT
    id_intervention,
    chauffeur.id_chauffeur as id_chauffeur,
    chauffeur.nom,
    prenom,
    tracteur.id_tracteur as id_tracteur,
    modele,
    parcelle.id_parcelle as id_parcelle,
    surface_ha,
    date_debut,
    date_fin,
    montant_recette,
    montant_gasoil
FROM intervention
JOIN chauffeur ON intervention.id_chauffeur = chauffeur.id_chauffeur
JOIN tracteur ON intervention.id_tracteur = tracteur.id_tracteur
JOIN parcelle ON intervention.id_parcelle = parcelle.id_parcelle;


SELECT
    date_debut AS date,
    modele AS tracteur,
    nom,
    prenom,
    SUM(surface_ha) AS hectares_travailles,
    SUM(montant_recette) AS montant_recette,
    SUM(montant_gasoil) AS montant_gasoil
FROM vue_intervention
GROUP BY date_debut, modele, nom, prenom;


SELECT
    modele,
    (SUM(montant_recette) - SUM(montant_gasoil)) AS benefice
FROM vue_intervention
GROUP BY modele;

SELECT
    (SUM(montant_recette) - SUM(montant_gasoil)) AS benefice,
    DATE(date_fin) AS date
FROM vue_intervention
GROUP BY DATE(date_fin);

INSERT INTO panne_tracteur (id_tracteur, date_debut, date_fin, motif) VALUES
(4, '2026-11-25', '2026-11-28', 'Changement courroie alternateur'),
(2, '2026-12-02', '2026-12-02', 'Problème hydraulique relevage'),
(3, '2026-12-03', '2026-12-04', 'Fuite circuit gasoil'),
(1, '2026-12-10', NULL, 'Révision embrayage en cours');



SELECT
    tracteur.id_tracteur,
    modele
FROM tracteur
WHERE tracteur.id_tracteur NOT IN (
    SELECT id_tracteur
    FROM panne_tracteur
    WHERE date_debut <= '2026-12-03'
    AND (date_fin IS NULL OR date_fin >= '2026-12-03')
);

SELECT
    tracteur.id_tracteur,
    modele
FROM tracteur
WHERE tracteur.id_tracteur NOT IN (
    SELECT id_tracteur
    FROM panne_tracteur
    WHERE date_debut <= '2026-12-01'
    AND (date_fin IS NULL OR date_fin >= '2026-12-01')
);

SELECT
    tracteur.id_tracteur,
    modele
FROM tracteur
WHERE tracteur.id_tracteur NOT IN (
    SELECT id_tracteur
    FROM panne_tracteur
    WHERE date_debut <= '2026-12-10'
    AND (date_fin IS NULL OR date_fin >= '2026-12-10')
);

-- salaire
SELECT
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
GROUP BY date(date_debut), id_chauffeur, nom, prenom, vue_intervention.id_tracteur, modele, recette_minimum, taux_haut, taux_bas
ORDER BY date(date_debut), nom;