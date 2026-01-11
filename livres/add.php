<?php
require '../config/db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Nettoyage des données
    $titre = trim($_POST['titre']);
    $auteur = trim($_POST['auteur']);
    $description = trim($_POST['description']);
    $exemplaires = (int) $_POST['exemplaires'];

    // Vérification minimale
    if ($titre && $auteur && $description) {

        $couverture = null;

        // Upload image (simple et sûr)
        if (!empty($_FILES['couverture']['name'])) {

            $extension = strtolower(pathinfo($_FILES['couverture']['name'], PATHINFO_EXTENSION));
            $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($extension, $extensionsAutorisees)) {

                $couverture = uniqid('livre_') . '.' . $extension;

                $uploadDir = __DIR__ . '/../../uploads/couvertures/';
                
                // Create directory if not exists
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                move_uploaded_file(
                    $_FILES['couverture']['tmp_name'],
                    $uploadDir . $couverture
                );
            }
        }

        // Insertion en base
        $stmt = $pdo->prepare("
            INSERT INTO livres (titre, auteur, description, couverture, nombre_exemplaires)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $titre,
            $auteur,
            $description,
            $couverture,
            $exemplaires
        ]);

        $message = "Livre ajouté avec succès";
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
</head>
<body>
    <?php require '../template/header.php'; ?>

<h2>Ajouter un livre</h2>

<?php if ($message): ?>
    <p style="color:green"><?= $message ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

    <label>Titre</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Auteur</label><br>
    <input type="text" name="auteur" required><br><br>

    <label>Description</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Nombre d'exemplaires</label><br>
    <input type="number" name="exemplaires" min="0" required><br><br>

    <label>Couverture</label><br>
    <input type="file" name="couverture" accept="image/*"><br><br>

    <button type="submit">Ajouter le livre</button>

</form>
<?php require '../template/footer.php'; ?>
</body>
</html>