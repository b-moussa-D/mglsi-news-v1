<?php
// Connexion à la base de données MySQL (XAMPP)
$host = 'localhost';
$dbname = 'mglsi_news';
$user = 'root';      // utilisateur par défaut XAMPP
$pass = '';          // mot de passe vide par défaut XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
