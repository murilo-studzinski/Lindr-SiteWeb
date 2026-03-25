<?php
// Credenciais do Banco de Dados
$host = 'localhost'; // Ou o IP do seu servidor de banco
$db   = 'lindr4';   // Nome do banco que você upou (lindr4)
$user = 'root';     // Seu usuário do MySQL (geralmente root no XAMPP/WAMP)
$pass = '';         // Sua senha do MySQL (geralmente vazia no XAMPP/WAMP)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     // ESTA LINHA CRIA A VARIÁVEL GLOBAL $conn
     $conn = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Se a conexão falhar, define $conn como null (que é pego pelo debug no perfil.php)
     error_log("Erro de Conexão com o Banco de Dados: " . $e->getMessage());
     $conn = null;
     // Não use exit() aqui, apenas deixe $conn como null
}