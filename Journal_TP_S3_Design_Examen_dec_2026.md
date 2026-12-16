# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) |  |
| Lien du dépôt Git | https://github.com/nomena69/examen-20261216.git |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite |
| Heure de début du TP | 8h30 |
| Heure de fin du TP | 14h22 |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | 4651 | helinombana@gmail.com | Helinombana  |
| Étudiant 2 | 4866 | nomena.rajaonson7@gmail.com | nomena69 |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E1,E2 | 8h45 | 10h20 | oui |
| 2. Requêtes SQL : activité et bénéfices | E1,E2 | 9h55 | 10h35 | oui |
| 3. Pannes et disponibilité | E1 | 10h40 | 11h02 | oui |
| 4. Salaire et pourcentages modifiables | E2 | 11h05 | 11h36 | oui |
| 5. Application web (3 pages) | E1, E2 | 11h40 | 14h22 | oui |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 10h20 | E2 | vrai_commitPrincipal-1 | Conception et base de données  |
| 10h35 | E2 | vrai_commitPrincipal-2 | Requêtes SQL : activité et bénéfices |
|  11h04 | E1 | vrai_commitPrincipal-3 | Pannes et disponibilité |
|  11h37 | E2 | vrai_commitPrincipal-4 | Salaire et pourcentages modifiables |
|  13h20 | E1 | Formulaire d'ajout | Application web |
|  13h45 | E2 | Liste par jour | Application web |
|  14h20 | E1 | Formulaire salaire + liste salaire journalier | Application web |
|  14h25 | E2 | vrai_commitPrincipal-5 | Application web |


---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| parcelle | Stock les parcelles agricoles des clients ainsi que leur surface connue à l'avance en hectares.  | id_parcelle, nom, surface_ha |
| tracteur | Répertorie les tracteurs de la coopérative et fixe le montant de recette minimum journalier attendu pour chacun.  | id_tracteur, modele, recette_minimum|
| chauffeur | Répertorie les chauffeurs qui conduisent les tracteurs lors des interventions journalières.intervention : Enregistre chaque travail effectué sur une parcelle par un tracteur et un chauffeur donné, avec les dates/heures, la recette encaissée et le gasoil consommé. | id_chauffeur, nom, prenom |
| intervention | Enregistre chaque travail effectué sur une parcelle par un tracteur et un chauffeur donné, avec les dates/heures, la recette encaissée et le gasoil consommé. | id_intervention, id_tracteur, id_chauffeur, id_parcelle, date_debut, date_fin, montant_recette, montant_gasoil |
| panne_tracteur | Enregistre les périodes d'immobilisation d'un tracteur en panne afin de vérifier sa disponibilité à une date donnée et de calculer le taux de pannes mensuel. | id_panne, id_tracteur, date_debut, date_fin, motif | 
|regle_salaire| Conserve l'historique des pourcentages de calcul du salaire journalier (taux haut et taux bas) selon leur période de validité afin que les anciens salaires restent exacts après modification.   |id_regle, taux_haut, taux_bas, date_debut_effet, date_fin_effet |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

![Schéma MLD](img/schema.png)

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : dans la table intervention
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : dans la table panne_tracteur
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : dans la colonne recette_minimum dans tracteur
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : dans les colonnes taux_haut et taux_bas dans regle_salaire

### 3.4 Script de création et données de test

Fichiers du dépôt : `sql/` (indiquer les noms)

```sql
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

INSERT INTO panne_tracteur (id_tracteur, date_debut, date_fin, motif) VALUES
(4, '2026-11-25', '2026-11-28', 'Changement courroie alternateur'),
(2, '2026-12-02', '2026-12-02', 'Problème hydraulique relevage'),
(3, '2026-12-03', '2026-12-04', 'Fuite circuit gasoil'),
(1, '2026-12-10', NULL, 'Révision embrayage en cours');

INSERT INTO regle_salaire (taux_haut, taux_bas, date_debut_effet, date_fin_effet) VALUES
(20.00, 6.00, '2026-01-01', '2026-12-02');


INSERT INTO regle_salaire (taux_haut, taux_bas, date_debut_effet, date_fin_effet) VALUES
(22.00, 7.00, '2026-12-03', NULL);

```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql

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

```

Résultat obtenu (copie du tableau ou capture) :


![Liste par jour des tracteurs et du chauffeur](img/req-1.png)

Difficultés rencontrées :

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT
    modele,
    (SUM(montant_recette) - SUM(montant_gasoil)) AS benefice
FROM vue_intervention
GROUP BY modele;
```

Résultat obtenu :

![otal du bénéfice par tracteur](img/req-2.png)


Vérification manuelle d'au moins un total (calcul à la main) :

### Demande 3 – Total du bénéfice par jour

```sql
SELECT
    (SUM(montant_recette) - SUM(montant_gasoil)) AS benefice,
    DATE(date_fin) AS date
FROM vue_intervention
GROUP BY DATE(date_fin);
```

Résultat obtenu :

![Total du bénéfice par jour](img/req-3.png)


---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 2026-12-02 | 1,3,4 | 1,3,4 | oui |
| 2026-12-01 | 1,2,3,4 | 1,2,3,4 | oui |
| 2026-12-10 | 2,3,4 | 2,3,4 | oui |

```sql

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

```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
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
```

Résultat obtenu :

![salaire journalier](img/req-4.png)


### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) : date d'effet dans regle_salaire

Schéma de la table des pourcentages :

```sql
CREATE TABLE regle_salaire (
    id_regle INTEGER PRIMARY KEY AUTO_INCREMENT,
    taux_haut DECIMAL(5, 2) NOT NULL,
    taux_bas DECIMAL(5, 2) NOT NULL,
    date_debut_effet DATE NOT NULL,
    date_fin_effet DATE
);
```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| 1 | 2026-12-01 | 20000 | 26400 | non |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | routes.php |
| Contrôleurs | FormController, ListController, SalaireController |
| Modèles ou accès base de données | InterventionModel,  ListModel, SalaireModel |
| Vues | accueil.php, liste.php, regle_salaire.php, salaires.php |
| Configuration de la base | init.php |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | GET / ; POST /intervention  | FormController : 'affForm' ; FormController: 'insert_intervention'| Oui | E1 |
| Liste par jour avec filtre sur la date | GET /listeTraitement(/@date) | ListController: 'affListe' | Oui | E2 |
| Salaire journalier et modification des pourcentages | GET /salaires ; GET /salaires/pourcentages ; POST /salaires/pourcentages | SalaireController:affSalaireJournalier ;SalaireController: affFormRegle ; SalaireController: update_pourcentages | Oui | E1 |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : ![saisie](captures/saisie.png)
- Liste par jour : ![liste](captures/liste.png)
- Salaire : ![salaire](captures/salaire.png)
![salaire](captures/form.png)


### 7.4 Fonctionnalités non terminées ou limites connues

- Contrôle sur date effet 
- Gestion de doublon

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | 8h40 | E1 | Gemini | Genere moi des donnees pouvant etre inserer dans les tables du fichier commandes.sql | commande d'insertions de donnees |
| 2 | 10h10 | E2 | Gemini | comment on affiche des dates sans les heures | En SQL (MariaDB / MySQL), on utilise la fonction DATE() sur une colonne de type DATETIME ou TIMESTAMP pour ne garder que la date (AAAA-MM-JJ), sans l'heure. |
| 3 | 11h40 | E1 | Gemini |  adapte nos requete SQL pour qu'ils soient possible en SQLITE | commandes en sqlite |
| 4 | 12h30 | E2 | Gemini |  pour quoi on met @date entre parenthèses GET /listeTraitement(/@date) | ca permet de passer un parametre optionnel sur la route, donc si on renseigne pas, il n'y a pas de variable date |
| 5 | 14h46 | E2 | Gemini |  rajouter du css | nouveaux css |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée : 

---

## 10. Bilan

### Fonctionnalités opérationnelles

- Saisie (formulaire)
- Liste par jour (avec filtre sur date)
- Page du salaire journalier des chauffeurs, avec un formulaire pour modifier les pourcentagese

### Points bloquants restants

- Contrôle sur date effet 
- Gestion de doublon

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 : meilleur utilisation de MVC + liaison avec base (SQLite)
- Étudiant 2 : meilleur utilisation de MVC + liaison avec base (SQLite)
 
### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : Helinombana , Nomena
