
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <h1>Modifier le produit</h1>

    <?php if (!empty($erreur)): ?>
        <div class="error-message">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="POST"
          action="index.php?route=modifier&id=<?= (int) $produit->getId() ?>">

        <label>Libellé</label>
        <input type="text" name="libelle"
               value="<?= e($produit->getLibelle()) ?>" required>

        <label>Prix (DH)</label>
        <input type="number" name="prix" step="0.01" min="0.01"
               value="<?= e((string) $produit->getPrix()) ?>" required>

        <label>Quantité</label>
        <input type="number" name="quantite" min="0"
               value="<?= $produit->getQuantite() ?>" required>

        <label>Seuil d'alerte</label>
        <input type="number" name="seuil_alerte" min="0"
               value="<?= $produit->getSeuilAlerte() ?>" required>

        <label>Catégorie</label>
        <select name="categorie_id">
            <option value="">Sans catégorie</option>

            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>"
                    <?= $produit->getCategorie() == $categorie['id'] ? 'selected' : '' ?>>
                    <?= e($categorie['libelle']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <p>
        <a href="index.php?route=produits">Retour</a>
    </p>

</div>

</body>
</html>
