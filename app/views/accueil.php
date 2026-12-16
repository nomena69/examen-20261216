<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle intervention</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <p>
        <a href="/listeTraitement">Voir la liste des interventions</a>
        <a href="/salaires">Voir les salaires journaliers</a>
    </p>
    <h1>Ajouter une intervention</h1>

    <form action="intervention" method="POST">
        <div>
            <label for="id_tracteur">ID Tracteur :</label>
            <input type="number" name="id_tracteur" id="id_tracteur" required>
        </div>

        <div>
            <label for="id_chauffeur">ID Chauffeur :</label>
            <input type="number" name="id_chauffeur" id="id_chauffeur" required>
        </div>

        <div>
            <label for="id_parcelle">ID Parcelle :</label>
            <input type="number" name="id_parcelle" id="id_parcelle" required>
        </div>

        <div>
            <label for="date_debut">Date et heure de début :</label>
            <input type="datetime-local" name="date_debut" id="date_debut" required>
        </div>

        <div>
            <label for="date_fin">Date et heure de fin :</label>
            <input type="datetime-local" name="date_fin" id="date_fin" required>
        </div>

        <div>
            <label for="montant_recette">Montant recette :</label>
            <input type="number" step="0.01" name="montant_recette" id="montant_recette" required>
        </div>

        <div>
            <label for="montant_gasoil">Montant gasoil :</label>
            <input type="number" step="0.01" name="montant_gasoil" id="montant_gasoil" required>
        </div>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>