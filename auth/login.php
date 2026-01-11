<?php
session_start(); // Toujours en premier

require '../config/db.php';

// Récupération des données POST
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validation simple des champs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($email) || empty($password)) {
        $error = "Veuillez entrer votre email et votre mot de passe.";
    } else {

        // Préparation et exécution de la requête
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            
            // Régénère l’ID de session (anti session-fixation)
            session_regenerate_id(true);

            // Stockage des infos essentielles en session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];

            // Redirection vers page protégée
            header("Location: ../index.php");
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>

<?php if (!empty($error)): ?>
    <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form action="login.php" method="post">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>"><br>

    <label for="password">Mot de passe:</label>
    <input type="password" id="password" name="password" required><br>

    <input type="submit" value="Se connecter">
</form>
<p>
    Vous n'avez pas de compte ? <a href="register.php">S'inscrire</a>
</p>
</body>
</html>
