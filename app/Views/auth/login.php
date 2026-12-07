
<?php
$erreur = $erreur ?? null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - E-Stock Pro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <h1>E-Stock Pro</h1>
    <p>Gestion intelligente de stock</p>

    <?php if ($erreur): ?>
        <div class="error-message">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?route=login">

        <label for="email">Adresse email</label>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="exemple@email.com"
            required
        >

        <label for="mot_de_passe">Mot de passe</label>
        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            placeholder="Votre mot de passe"
            required
        >

        <button type="submit">Se connecter</button>

    </form>

</div>

</body>
</html>
