🏛️ PROJET : Gestion d’une Bibliothèque Numérique (Académique)
📁 Structure du projet (simple et propre)
bibliotheque/
│
├── config/
│   └── db.php
│
├── uploads/
│   └── couvertures/
│
├── livres/
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   └── list.php
│
├── wishlist/
│   ├── add.php
│   └── list.php
│
├── emprunts/
│   ├── emprunter.php
│   ├── retourner.php
│   └── mes_emprunts.php
│
├── auth/
│   ├── login.php
│   └── logout.php
│
└── index.php

🗄️ Base de données (MySQL – WAMP)
📌 roles
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50)
);
INSERT INTO roles (nom) VALUES ('admin'), ('lecteur');

📌 users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255),
    role_id INT,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

📌 livres
CREATE TABLE livres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255),
    auteur VARCHAR(255),
    description TEXT,
    couverture VARCHAR(255),
    nombre_exemplaires INT
);

📌 wishlist
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    livre_id INT,
    UNIQUE(user_id, livre_id)
);

📌 emprunts
CREATE TABLE emprunts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    livre_id INT,
    date_emprunt DATE,
    date_retour_prevue DATE,
    date_retour_effective DATE NULL
);

🔌 Connexion à la base (PDO)

config/db.php

<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=biblio;charset=utf8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

📚 CRUD LIVRES
➕ Ajouter un livre + upload image

livres/add.php

<?php
require '../config/db.php';

if ($_POST) {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $description = $_POST['description'];
    $exemplaires = $_POST['nombre_exemplaires'];

    $image = null;
    if (!empty($_FILES['couverture']['name'])) {
        $ext = pathinfo($_FILES['couverture']['name'], PATHINFO_EXTENSION);
        $image = uniqid().".".$ext;
        move_uploaded_file(
            $_FILES['couverture']['tmp_name'],
            "../uploads/couvertures/".$image
        );
    }

    $stmt = $pdo->prepare("
        INSERT INTO livres (titre, auteur, description, couverture, nombre_exemplaires)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$titre, $auteur, $description, $image, $exemplaires]);
}

📄 Liste des livres

livres/list.php

<?php
require '../config/db.php';
$livres = $pdo->query("SELECT * FROM livres")->fetchAll();

✏ Modifier un livre
$stmt = $pdo->prepare("
    UPDATE livres
    SET titre=?, auteur=?, description=?, nombre_exemplaires=?
    WHERE id=?
");
$stmt->execute([$titre, $auteur, $description, $exemplaires, $id]);

❌ Supprimer un livre
$stmt = $pdo->prepare("DELETE FROM livres WHERE id=?");
$stmt->execute([$id]);

❤️ Liste de souhaits (Wishlist)
➕ Ajouter
$stmt = $pdo->prepare("
    INSERT IGNORE INTO wishlist (user_id, livre_id)
    VALUES (?, ?)
");
$stmt->execute([$user_id, $livre_id]);

📋 Voir ma wishlist
$stmt = $pdo->prepare("
    SELECT l.*
    FROM wishlist w
    JOIN livres l ON l.id = w.livre_id
    WHERE w.user_id = ?
");
$stmt->execute([$user_id]);

📥 Emprunt de livre (15 jours fixes)

emprunts/emprunter.php

<?php
require '../config/db.php';

$stmt = $pdo->prepare("
    INSERT INTO emprunts (user_id, livre_id, date_emprunt, date_retour_prevue)
    VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 15 DAY))
");
$stmt->execute([$user_id, $livre_id]);

$pdo->prepare("
    UPDATE livres
    SET nombre_exemplaires = nombre_exemplaires - 1
    WHERE id = ?
")->execute([$livre_id]);

📤 Retour de livre
$pdo->prepare("
    UPDATE emprunts
    SET date_retour_effective = CURDATE()
    WHERE id=?
")->execute([$emprunt_id]);

$pdo->prepare("
    UPDATE livres
    SET nombre_exemplaires = nombre_exemplaires + 1
    WHERE id=?
")->execute([$livre_id]);

🔐 Authentification simple (académique)
password_hash($password, PASSWORD_BCRYPT);

password_verify($password, $hash);

🎓 Ce que ton professeur va appréci