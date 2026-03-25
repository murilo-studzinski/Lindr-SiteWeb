<?php
session_start();
require 'config.php';

echo "<h2>🧪 TESTE COMPLETO DO SISTEMA</h2>";

// Verificar usuário
if (!isset($_SESSION['usuario_id'])) {
    die("❌ Usuário não logado");
}

$usuario_id = $_SESSION['usuario_id'];
echo "<p>✅ Usuário ID: $usuario_id</p>";

// 1. Verificar likes dados
echo "<h3>❤️ LIKES DADOS:</h3>";
$sql_likes = "SELECT l.*, u.nome as liked_name 
              FROM likes l 
              JOIN usuarios u ON l.liked_id = u.id 
              WHERE l.usuario_id = ?";
$stmt = $conn->prepare($sql_likes);
$stmt->execute([$usuario_id]);
$likes = $stmt->fetchAll();

if (empty($likes)) {
    echo "<p style='color: red;'>❌ Nenhum like dado ainda</p>";
} else {
    echo "<pre>";
    print_r($likes);
    echo "</pre>";
}

// 2. Verificar likes recebidos
echo "<h3>❤️ LIKES RECEBIDOS:</h3>";
$sql_likes_received = "SELECT l.*, u.nome as liker_name 
                       FROM likes l 
                       JOIN usuarios u ON l.usuario_id = u.id 
                       WHERE l.liked_id = ?";
$stmt = $conn->prepare($sql_likes_received);
$stmt->execute([$usuario_id]);
$likes_received = $stmt->fetchAll();

if (empty($likes_received)) {
    echo "<p style='color: red;'>❌ Nenhum like recebido ainda</p>";
} else {
    echo "<pre>";
    print_r($likes_received);
    echo "</pre>";
}

// 3. Verificar MATCHES
echo "<h3>💕 MATCHES:</h3>";
$sql_matches = "SELECT m.*, 
                       u1.nome as user1_name,
                       u2.nome as user2_name
                FROM matches m
                JOIN usuarios u1 ON m.usuario1_id = u1.id
                JOIN usuarios u2 ON m.usuario2_id = u2.id
                WHERE m.usuario1_id = ? OR m.usuario2_id = ?";
$stmt = $conn->prepare($sql_matches);
$stmt->execute([$usuario_id, $usuario_id]);
$matches = $stmt->fetchAll();

if (empty($matches)) {
    echo "<p style='color: red;'>❌ Nenhum match encontrado</p>";
} else {
    echo "<pre>";
    print_r($matches);
    echo "</pre>";
}

// 4. Verificar possíveis matches (likes mútuos)
echo "<h3>🔍 POSSÍVEIS MATCHES (likes mútuos):</h3>";
$sql_possible_matches = "SELECT l1.usuario_id as user1, l2.usuario_id as user2, u.nome
                         FROM likes l1
                         JOIN likes l2 ON l1.usuario_id = l2.liked_id AND l1.liked_id = l2.usuario_id
                         JOIN usuarios u ON l2.usuario_id = u.id
                         WHERE l1.usuario_id = ?";
$stmt = $conn->prepare($sql_possible_matches);
$stmt->execute([$usuario_id]);
$possible_matches = $stmt->fetchAll();

if (empty($possible_matches)) {
    echo "<p style='color: orange;'>⚠️ Nenhum like mútuo encontrado</p>";
} else {
    echo "<pre>";
    print_r($possible_matches);
    echo "</pre>";
}
?>