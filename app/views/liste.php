<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste par jour</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <p><a href="/">Retour</a></p>
    <h1>Liste tracteur/chauffeur par jour</h1>

    <form method="GET" action="/listeTraitement">
        <label for="date">Filtrer par date :</label>
        <input type="date" id="date" name="date" value="<?= htmlspecialchars((string) ($dateFiltre ?? '')) ?>">
        <button type="submit">Filtrer</button>
        <a href="/listeTraitement">Tout afficher</a>
    </form>

    <?php if (!empty($listeParJour)): ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Tracteur</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Hectares travaillés</th>
                    <th>Montant recette</th>
                    <th>Montant gasoil</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listeParJour as $ligne): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $ligne['date']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['tracteur']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['nom']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['prenom']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['hectares_travailles']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['montant_recette']) ?></td>
                        <td><?= htmlspecialchars((string) $ligne['montant_gasoil']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune intervention trouvée pour cette date.</p>
    <?php endif; ?>
</body>
</html>