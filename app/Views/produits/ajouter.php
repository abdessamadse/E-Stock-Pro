
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <h1>Ajouter un produit</h1>

    <?php if (!empty($erreur)): ?>
        <div class="error-message">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=ajouter">

        <label>Libellé</label>
        <input type="text" name="libelle" required>

        <label>Prix (DH)</label>
        <input type="number" name="prix" step="0.01" min="0.01" required>

        <label>Quantité</label>
        <input type="number" name="quantite" min="0" required>

        <label>Seuil d'alerte</label>
        <input type="number" name="seuil_alerte" min="0" value="5" required>

        <label>Catégorie</label>
        <select name="categorie_id">
            <option value="">Sans catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>">
                    <?= e($categorie['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Ajouter le produit</button>

    </form>

    <p>
        <a href="index.php?route=produits">Retour au Dashboard</a>
    </p>

</div>

</body>
</html>
