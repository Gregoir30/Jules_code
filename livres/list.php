<?php
session_start();
require '../config/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Récupérer tous les livres
$stmt = $pdo->query("SELECT * FROM livres ORDER BY id DESC");
$livres = $stmt->fetchAll();

// Image par défaut si pas de couverture
$defaultImage = '../uploads/couvertures/default.jpg';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des livres</title>
    <style>
        .livre { border:1px solid #ccc; padding:10px; margin:10px; width:300px; display:inline-block; vertical-align:top;}
        .livre img { width:120px; height:160px; object-fit:cover; }
        .actions a { margin-right:5px; text-decoration:none; }
    </style>
</head>
<body>
    <?php require '../template/header.php'; ?>

    <!-- formulaire de recherche pour les livres -->
    <form method="GET" action="search.php">
        <input type="text" name="q" placeholder="Rechercher un livre...">
        <button type="submit">
            <i class="fa fa-search"></i>
        </button>
    </form> 

<h2>Liste des livres</h2>

<p>
    <a href="add.php">Ajouter un livre</a> | 
    <a href="../index.php">Accueil</a> | 
    <a href="../auth/logout.php">Déconnexion</a>
</p>

<?php foreach($livres as $livre): ?>
    <div class="livre">
        <img src="../uploads/couvertures/<?= $livre['couverture'] ? $livre['couverture'] : 'default.jpg' ?>" alt="Couverture"><br>
        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
        <p>Auteur : <?= htmlspecialchars($livre['auteur']) ?></p>
        
        <div class="actions">
            <a href="show.php?id=<?= $livre['id'] ?>" class="btn">👀 Voir</a>
            <a href="edit.php?id=<?= $livre['id'] ?>" class="btn warning">✏️ Modifier</a>
            <form action="delete.php" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $livre['id'] ?>">
                <button type="submit" class="btn danger" onclick="return confirm('Êtes-vous sûr ?')">🗑️ Supprimer</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>
<?php require '../template/footer.php'; ?>

</body>
</html>