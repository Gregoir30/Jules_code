<?php
session_start();
require '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et sanitation des données
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // 1) Validation des champs
    if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } elseif ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit faire au moins 8 caractères.";
    } else {

        // 2) Vérifier si l'email existe
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Cet email est déjà utilisé.";
        } else {

            // 3) Hash du mot de passe sécurisé
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // 4) Insérer l'utilisateur
            $stmt = $pdo->prepare("
                INSERT INTO users (nom, email, password, role_id)
                VALUES (?, ?, ?, 2)
            ");

            $stmt->execute([$username, $email, $hashedPassword]);

            // 5) Récupérer l'ID du nouvel utilisateur
            $user_id = $pdo->lastInsertId();

            // 6) Création de la session
            $_SESSION['user_id']  = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['email']    = $email;
            $_SESSION['role']     = 'lecteur';

            // Redirection vers l’accueil
            header("Location: ../index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

<h2>Inscription</h2>

<?php if (!empty($error)): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Nom d'utilisateur</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mot de passe</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirmer le mot de passe</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">S'inscrire</button>
</form>

<p>Vous avez deja un compte ? <a href="login.php">Se connecter</a></p>

</body>
</html>
