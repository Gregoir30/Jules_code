<?php
$pdo = new PDO(
    "mysql:host=localhost;dbname=bibliotheque_Jules;charset=utf8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

