<?php
session_start();
require '../config/db.php';

// Vérifier session
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Préparer et exécuter la requête
$stmt = $pdo->prepare("SELECT id, nom, email, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // Si l'utilisateur n'existe plus
    echo "Utilisateur introuvable";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profil utilisateur</title>
<style>
    body { font-family: Arial, sans-serif; }
    .profile { border:1px solid #ccc; padding:20px; width:400px; margin:50px auto; }
    .profile h2 { margin-bottom:10px; }
    .profile p { margin:5px 0; }
    a { text-decoration:none; margin-top:10px; display:inline-block; }
</style>
</head>
<body>
    <?php require './template/header.php'; ?>


<div class="profile">
    <h2>Profil de <?= htmlspecialchars($user['nom']) ?></h2>
    <p><strong>Email :</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Date de création :</strong> <?= htmlspecialchars($user['created_at'] ?? 'Non renseignée') ?></p>

    <a href="../index.php">⬅ Retour à l'accueil</a>
    <a href="../auth/logout.php" style="margin-left:10px; color:red;">Se déconnecter</a>
</div>
<?php require './template/footer.php'; ?>

</body>
</html>
