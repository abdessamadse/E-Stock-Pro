
<?php
$categories = $categories ?? [];

$nomsCategories = [];

foreach ($categories as $categorie) {
    $nomsCategories[(int) $categorie['id']] = $categorie['libelle'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Stock Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>E-Stock Pro</h1>

    <nav>
        <span>
            Bonjour,
            <?= e($_SESSION['user']['prenom']) ?>
        </span>

        <a href="index.php?route=logout">Déconnexion</a>
    </nav>
</header>

<main class="dashboard">

    <h2>Tableau de bord</h2>

    <section class="stats">

        <div class="stat-card">
            <h3>Valeur totale du stock</h3>
            <p><?= number_format($statistiques['valeur_totale'], 2) ?> DH</p>
        </div>

        <div class="stat-card">
            <h3>Nombre de références</h3>
            <p><?= (int) $statistiques['nb_references'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Alertes de stock</h3>
            <p><?= (int) $statistiques['nb_alertes'] ?></p>
        </div>

    </section>

    <h2>Liste des produits</h2>
    <a href="index.php?route=exporter" class="btn-export">
    Exporter CSV
</a>

    <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>
        <a href="index.php?route=ajouter" class="btn-add">
            + Ajouter un produit
        </a>
    <?php endif; ?>

    <form method="GET" action="index.php">
        <input type="hidden" name="route" value="produits">
        <select name="categorie">
    <option value="">Toutes les catégories</option>

    <?php foreach ($categories as $categorie): ?>
        <option
            value="<?= (int) $categorie['id'] ?>"
            <?= $categorieId == $categorie['id'] ? 'selected' : '' ?>
        >
            <?= e($categorie['libelle']) ?>
        </option>
    <?php endforeach; ?>
</select>

        <input
            type="text"
            name="recherche"
            placeholder="Rechercher un produit..."
            value="<?= e($recherche) ?>"
        >

        <button type="submit">Rechercher</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Libellé</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?= e((string) $produit->getId()) ?></td>
                    <td><?= e($produit->getLibelle()) ?></td>
                    <td><?= number_format($produit->getPrix(), 2) ?> DH</td>
                    <td><?= $produit->getQuantite() ?></td>
                    <td>
    <?= e(
        $nomsCategories[(int) $produit->getCategorie()]
        ?? 'Sans catégorie'
    ) ?>
</td>
                    <td>
                        <?php if ($produit->estEnAlerte()): ?>
                            <span class="alert">ALERTE STOCK</span>
                        <?php else: ?>
                            <span class="success">EN STOCK</span>
                        <?php endif; ?>
                    </td>

                    

<td>
    <?php if ($_SESSION['user']['role'] === 'ADMIN'): ?>

        <a href="index.php?route=modifier&id=<?= (int) $produit->getId() ?>"
           class="btn-edit">
            Modifier
        </a>

        <form method="POST" action="index.php?route=supprimer"
              onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');"
              style="display:inline;">
            <input type="hidden" name="id"
                   value="<?= (int) $produit->getId() ?>">
            <button type="submit" class="btn-delete">
                Supprimer
            </button>
        </form>

    <?php endif; ?>

    <?php if (in_array($_SESSION['user']['role'], ['ADMIN', 'GESTIONNAIRE'], true)): ?>

        <form method="POST" action="index.php?route=ajusterQuantite"
              style="display:inline;">
            <input type="hidden" name="id"
                   value="<?= (int) $produit->getId() ?>">
            <input type="hidden" name="delta" value="1">
            <button type="submit">+</button>
        </form>

        <form method="POST" action="index.php?route=ajusterQuantite"
              style="display:inline;">
            <input type="hidden" name="id"
                   value="<?= (int) $produit->getId() ?>">
            <input type="hidden" name="delta" value="-1">
            <button type="submit">-</button>
        </form>

    <?php endif; ?>
</td>

                </tr>
            <?php endforeach; ?>

            <?php if (empty($produits)): ?>
                <tr>
                    <td colspan="7">Aucun produit trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</main>

</body>
</html>
