<?php
require '../config/db.php';
require '../template/header.php';

$searchTerm = isset($_GET['q']) ? trim($_GET['q']) : '';

// Requête sécurisée
$stmt = $pdo->prepare("SELECT * FROM livres 
    WHERE titre LIKE :term 
    OR auteur LIKE :term
    OR description LIKE :term
    ORDER BY titre ASC");
$stmt->execute(['term' => "%$searchTerm%"]);
$results = $stmt->fetchAll();
?>

<div class="container">
    <h2>Résultats pour "<?= htmlspecialchars($searchTerm) ?>"</h2>
    
    <?php if(empty($results)): ?>
        <p>Aucun livre trouvé</p>
    <?php else: ?>
        <div class="livre-grid">
            <?php foreach($results as $livre): ?>
                <div class="livre-card">
                    <img src="../uploads/couvertures/<?= $livre['couverture'] ?>" alt="Couverture">
                    <h3><?= htmlspecialchars($livre['titre']) ?></h3>
                    <p><?= htmlspecialchars($livre['auteur']) ?></p>
                    <a href="show.php?id=<?= $livre['id'] ?>" class="btn">Voir détails</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <a href="list.php" class="back-link">← Retour à la liste</a>
</div>

<?php require '../template/footer.php'; ?>