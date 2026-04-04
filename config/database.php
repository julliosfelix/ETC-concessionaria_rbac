<?php
// /config/database.php
$host = '127.0.0.1';
$port = '3307'; // A porta customizada do seu MySQL
$db   = 'db_concessionaria_rbac';
$user = 'root';
$pass = '';

try {
    // Adicionamos 'port=$port;' dentro da string do PDO
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>