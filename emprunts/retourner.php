<?php
session_start();
require '../config/db.php';

// Vérifier si utilisateur connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Vérifier si un ID d'emprunt est passé
if (!isset($_GET['id'])) {
    header("Location: mes_emprunts.php");
    exit;
}

$emprunt_id = (int) $_GET['id'];

// Récupérer l'emprunt
$stmt = $pdo->prepare("SELECT * FROM emprunts WHERE id = ? AND user_id = ?");
$stmt->execute([$emprunt_id, $user_id]);
$emprunt = $stmt->fetch();

if (!$emprunt) {
    exit("Emprunt introuvable.");
}

// Incrémenter le nombre d'exemplaires du livre
$stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaires = nombre_exemplaires + 1 WHERE id = ?");
$stmt->execute([$emprunt['livre_id']]);

// Supprimer l'emprunt (ou tu peux ajouter un champ 'retourné' si tu veux garder l'historique)
$stmt = $pdo->prepare("DELETE FROM emprunts WHERE id = ?");
$stmt->execute([$emprunt_id]);

// Redirection vers mes emprunts
header("Location: mes_emprunts.php");
exit;
