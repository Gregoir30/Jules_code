<?php
session_start();
require '../config/db.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['livre_id'])) {

    $livre_id = (int) $_POST['livre_id'];

    // Récupérer le livre
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$livre_id]);
    $livre = $stmt->fetch();

    if (!$livre) {
        exit("Livre introuvable");
    }

    if ($livre['nombre_exemplaires'] <= 0) {
        exit("Ce livre n'est pas disponible pour l'emprunt");
    }

    // Calculer la date de retour (15 jours)
    $date_emprunt = date('Y-m-d');
    $date_retour = date('Y-m-d', strtotime('+15 days'));

    // Insérer l'emprunt
    $stmt = $pdo->prepare("
        INSERT INTO emprunts (user_id, livre_id, date_emprunt, date_retour)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $livre_id, $date_emprunt, $date_retour]);

    // Mettre à jour le nombre d'exemplaires
    $stmt = $pdo->prepare("UPDATE livres SET nombre_exemplaires = nombre_exemplaires - 1 WHERE id = ?");
    $stmt->execute([$livre_id]);

    // Redirection vers page des emprunts
    header("Location: mes_emprunts.php");
    exit;
} else {
    echo "Aucun livre sélectionné pour l'emprunt.";
}
?>

<a href="retourner.php?id=<?= $emprunt['id'] ?>" 
   onclick="return confirm('Voulez-vous vraiment retourner ce livre ?')">
   🔄 Retourner
</a>