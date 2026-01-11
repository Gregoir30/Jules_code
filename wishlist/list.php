<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT l.* FROM wishlist w
JOIN livres l ON w.livre_id = l.id
WHERE w.user_id = ?");
$stmt->execute([$user_id]);
$livres = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ma Wishlist</title>
</head>
<body>
    <?php require '../template/header.php'; ?>

    <h2>Ma Wishlist (<?= count($livres) ?>)</h2>
    
    <p>
        <a href="../livres/list.php">← Retour aux livres</a>
        <a href="../index.php">🏠 Accueil</a>
    </p>

    <?php if(empty($livres)): ?>
        <p>Votre wishlist est vide</p>
    <?php else: ?>
        <div class="livre-container">
            <?php foreach($livres as $livre): ?>
                <div class="livre">
                    <img src="../uploads/couvertures/<?= htmlspecialchars($livre['couverture'] ?? 'default.jpg') ?>" alt="Couverture">
                    <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                    <p>Auteur : <?= htmlspecialchars($livre['auteur']) ?></p>
                    <form action="remove.php" method="POST">
                        <input type="hidden" name="livre_id" value="<?= $livre['id'] ?>">
                        <button type="submit">🗑️ Retirer</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php require '../template/footer.php'; ?>
</body>
</html>