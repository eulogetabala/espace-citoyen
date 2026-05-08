<?php
/**
 * db.php
 * PDO Database configuration for Espace Citoyen
 */

// MAMP : 127.0.0.1:8889 en TCP (évite l’erreur [2002] souvent causée par « localhost » + mauvais socket)
$host = '127.0.0.1';
$port = '8889';
$db   = 'espace_citoyen';
$user = 'root';
$pass = 'root'; // Adapter si besoin (ex. mot de passe vide sur une autre install)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
