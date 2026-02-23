<?php
$host = 'localhost'; // Ou o IP interno fornecido pela SaveinCloud
$db   = 'saveincloud_db';
$user = 'seu_usuario'; // Geralmente 'root' ou o usuário criado no painel
$pass = 'sua_senha';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>