<?php
session_start();
require '../config/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Vous devez être connecté pour ajouter à la wishlist";
    header("Location: ../auth/login.php");
    exit;
}

    if (!isset($_POST['id'])) {
        $_SESSION['error'] = "Aucun livre sélectionné";
        header("Location: ../livres/list.php");
        exit;
    }

$livre_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

try {
    // Vérifier si le livre existe déjà dans la wishlist
    $check = $pdo->prepare("SELECT * FROM wishlist WHERE user_id = ? AND livre_id = ?");
    $check->execute([$user_id, $livre_id]);
    
    if ($check->rowCount() === 0) {
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, livre_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $livre_id]);
        $_SESSION['success'] = "Livre ajouté à la wishlist";
        header("Location: ../livres/show.php?id=$livre_id");
    } else {
        $_SESSION['info'] = "Ce livre est déjà dans votre wishlist";
    }
} catch (PDOException $e) {
    $_SESSION['error'] = "Erreur lors de l'ajout : " . $e->getMessage();
}

header("Location: ../livres/show.php?id=$livre_id");
exit;