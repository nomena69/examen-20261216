<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Règle de salaire</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <h1>Règle de salaire</h1>

    <p><a href="/salaires">Retour</a></p>

    <form action="/salaires/pourcentages" method="POST">
        <div>
            <label for="taux_bas">Taux bas (%)</label>
            <input type="number" name="taux_bas" id="taux_bas" value="<?= $regle['taux_bas'] ?>" required>
        </div>

        <div>
            <label for="taux_haut">Taux haut (%)</label>
            <input type="number" name="taux_haut" id="taux_haut" value="<?= $regle['taux_haut'] ?>" required>
        </div>

        <div>
            <label for="date_debut_effet">Date début effet</label>
            <input type="date" name="date_debut_effet" id="date_debut_effet" required>
        </div>

        <div>
            <label for="date_fin_effet">Date fin effet</label>
            <input type="date" name="date_fin_effet" id="date_fin_effet">
        </div>

        <button type="submit">Valider</button>
    </form>
</body>
</html>