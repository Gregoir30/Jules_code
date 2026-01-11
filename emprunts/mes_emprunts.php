<?php
session_start();
require '../config/db.php';

// Vérifier la connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT 
        e.id AS emprunt_id,
        e.date_emprunt,
        e.date_retour_prevue,
        e.date_retour_effective,
        l.titre,
        l.auteur,
        l.couverture
    FROM emprunts e
    JOIN livres l ON e.livre_id = l.id
    WHERE e.user_id = ?
");
$stmt->execute([$user_id]);
$emprunts = $stmt->fetchAll();

$defaultImage = '../uploads/couvertures/default.jpg';
?>

<?php if (empty($emprunts)): ?>
    <p>Aucun emprunt en cours</p>
<?php else: ?>
    <?php foreach($emprunts as $emprunt): ?>
        <!-- Afficher seulement les emprunts non retournés -->
        <?php if(empty($emprunt['date_retour_effective'])): ?>
            <div class="emprunt">
                <img src="../uploads/couvertures/<?= htmlspecialchars($emprunt['couverture'] ?: 'default.jpg') ?>" alt="Couverture">
                <strong><?= htmlspecialchars($emprunt['titre']) ?></strong><br>
                <em><?= htmlspecialchars($emprunt['auteur']) ?></em><br>
                <p><strong>Date d'emprunt :</strong> <?= htmlspecialchars($emprunt['date_emprunt']) ?></p>
                <p><strong>Date de retour prévue :</strong> <?= htmlspecialchars($emprunt['date_retour_prevue']) ?></p>

                <a href="retourner.php?id=<?= htmlspecialchars($emprunt['emprunt_id']) ?>"
                   onclick="return confirm('Voulez-vous vraiment retourner ce livre ?')">
                    <i class="fa fa-return"></i> Retourner
                </a>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
<style>
    .emprunt { border:1px solid #ccc; padding:10px; margin:10px; width:300px; display:inline-block; vertical-align:top;}
    .emprunt img { width:120px; height:160px; object-fit:cover; }
    .emprunt a { text-decoration:none; color:blue; }
</style>