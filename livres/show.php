<?php
session_start();
require '../config/db.php';

// Vérifier si utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Vérifier si id est passé
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = (int) $_GET['id'];

// Récupérer le livre
$stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
$stmt->execute([$id]);
$livre = $stmt->fetch();

if (!$livre) {
    echo "Livre introuvable";
    exit;
}

$defaultImage = '../uploads/couvertures/default.jpg';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du livre</title>
    <style>
        .livre { border:1px solid #ccc; padding:20px; width:400px; margin:20px auto; }
        .livre img { width:200px; height:280px; object-fit:cover; display:block; margin-bottom:10px; }
        .actions a { margin-right:10px; text-decoration:none; }
    </style>
</head>
<body>
    <?php require '../template/header.php'; ?>
    
    <div class="livre-details">
        <img src="../uploads/couvertures/<?= $livre['couverture'] ? $livre['couverture'] : 'default.jpg' ?>" alt="Couverture">
        <h2><?= htmlspecialchars($livre['titre']) ?></h2>
        <h4><?= htmlspecialchars($livre['auteur']) ?></h4>
        <p><?= nl2br(htmlspecialchars($livre['description'])) ?></p>
        <p><strong>Exemplaires disponibles :</strong> <?= $livre['nombre_exemplaires'] ?></p>
    
        <div class="actions">
            <!-- code php pour afficher les action d'edition et de suppression si le lecteur est un administrateur -->
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="edit.php?id=<?= $livre['id'] ?>"><i class="fas fa-edit"></i>
                    Éditer</a>
                <a href="delete.php?id=<?= $livre['id'] ?>" onclick="return confirm('Confirmer la suppression ?')"><i class="fas fa-trash-alt"></i> Supprimer</a>   
            <a href="edit.php?id=<?= $livre['id'] ?>"><i class="fas fa-edit"></i> Éditer</a>
            <a href="delete.php?id=<?= $livre['id'] ?>" onclick="return confirm('Confirmer la suppression ?')"><i class="fas fa-trash-alt"></i> Supprimer</a>
            <?php endif; ?>
            <a href="../emprunts/emprunter.php?id=<?= $livre['id'] ?>"><i class="fas fa-book"></i> Emprunter</a>
            <a href="../wishlist/add.php?id=<?= $livre['id'] ?>"><i class="fas fa-heart"></i> Ajouter à la wishlist</a>
            <a href="list.php"><i class="fas fa-backward"></i> Retour à la liste</a>
        </div>
    </div>

    <?php require '../template/footer.php'; ?>
</body>
</html>