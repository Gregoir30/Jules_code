<?php
require './config/db.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
<?php require './template/header.php'; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <h1>Bienvenue <?= htmlspecialchars($_SESSION['username']) ?></h1>
        <p><a href="auth/logout.php">Se déconnecter</a></p>
    <?php else: ?>
        <h1>Bienvenue sur le site</h1>
        <p>
            <a href="auth/login.php">Se connecter</a> |
            <a href="auth/register.php">S’inscrire</a>
        </p>
    <?php endif; ?>

    <!-- Ajouter ton contenu ici -->

<?php require './template/footer.php'; ?>
</body>
</html>