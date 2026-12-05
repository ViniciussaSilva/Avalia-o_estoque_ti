<?php
// ATENÇÃO: Estes parâmetros são do ambiente XAMPP antigo.
// Adapte-os para se comunicarem com o serviço de banco do seu docker-compose.yml!
$host    = 'db';
$usuario = 'root';
$senha   = 'root';
$banco   = 'db_estoque_ti';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Falha na conexão com o banco de dados: " . $e->getMessage());
}
?>