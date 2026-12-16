<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salaire journalier des chauffeurs</title>
</head>
<body>
    <h1>Salaire journalier des chauffeurs</h1>

    <p>
        <a href="salaires/pourcentages">Modifier les taux et dates d'effet</a>
        |
        <a href="/">Nouvelle intervention</a>
    </p>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Date</th>
                <th>Chauffeur</th>
                <th>Tracteur</th>
                <th>Total recette</th>
                <th>Recette min</th>
                <th>Salaire</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($lignes)): ?>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td><?= $ligne['date_debut'] ?></td>
                        <td><?= $ligne['nom'] . ' ' . $ligne['prenom'] ?></td>
                        <td><?= $ligne['modele'] ?></td>
                        <td><?= $ligne['SUM(montant_recette)'] ?></td>
                        <td><?= $ligne['recette_minimum'] ?></td>
                        <td><?= $ligne['salaire'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Aucun salaire journalier trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
