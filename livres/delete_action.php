<?php
require '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
$stmt->execute([$id]);

header("Location: list.php");
exit;
