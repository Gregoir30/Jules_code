<?php
require '../config/db.php';

// Vérifier si un id est passé
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = (int) $_GET['id'];

// Récupérer les données du livre
$stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
$stmt->execute([$id]);
$livre = $stmt->fetch();

if (!$livre) {
    echo "Livre introuvable";
    exit;
}

$message = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $description = trim($_POST['description']);
    $exemplaires = (int) $_POST['exemplaires'];

    // Gestion de l'upload de la couverture (optionnel)
    $couverture = $livre['couverture']; // conserver l'ancienne si rien n'est uploadé

    if (!empty($_FILES['couverture']['name'])) {

        $extension = strtolower(pathinfo($_FILES['couverture']['name'], PATHINFO_EXTENSION));
        $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $extensionsAutorisees)) {
            $couverture = uniqid('livre_') . '.' . $extension;
            move_uploaded_file(
                $_FILES['couverture']['tmp_name'],
                '../uploads/couvertures/' . $couverture
            );
        }
    }

    // Mise à jour en base
    $stmt = $pdo->prepare("
        UPDATE livres
        SET titre = ?, auteur = ?, description = ?, couverture = ?, nombre_exemplaires = ?
        WHERE id = ?
    ");
    $stmt->execute([
        $titre,
        $auteur,
        $description,
        $couverture,
        $exemplaires,
        $id
    ]);

    $message = "Livre mis à jour avec succès";

    // Recharger les données pour l'affichage
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le livre</title>
</head>
<body>
    <?php require './template/header.php'; ?>

<h2>Modifier le livre</h2>

<?php if ($message): ?>
    <p style="color:green"><?= $message ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <label>Titre</label><br>
    <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required><br><br>

    <label>Auteur</label><br>
    <input type="text" name="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required><?= htmlspecialchars($livre['description']) ?></textarea><br><br>

    <label>Nombre d'exemplaires</label><br>
    <input type="number" name="exemplaires" min="0" value="<?= $livre['nombre_exemplaires'] ?>" required><br><br>

    <label>Couverture actuelle</label><br>
    <?php if ($livre['couverture']): ?>
        <img src="../uploads/couvertures/<?= $livre['couverture'] ?>" width="120"><br>
    <?php else: ?>
        <span>Aucune couverture</span><br>
    <?php endif; ?>

    <label>Changer la couverture (optionnel)</label><br>
    <input type="file" name="couverture" accept="image/*"><br><br>

    <button type="submit">Mettre à jour</button>
    <a href="list.php">Annuler</a>

</form>
<?php require './template/footer.php'; ?>

</body>
</html>
