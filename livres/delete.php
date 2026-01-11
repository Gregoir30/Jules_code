<?php
if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = (int) $_GET['id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suppression</title>
</head>
<body>

<h3>Confirmation de suppression</h3>
<p>Êtes-vous sûr de vouloir supprimer ce livre ?</p>

<a href="delete_action.php?id=<?= $id ?>">
    <i class="fas fa-trash-alt"></i>
     Oui, supprimer</a> |
<a href="list.php">
    <i class="fas fa-undo-alt"></i>
     Annuler</a>

</body>
</html>
