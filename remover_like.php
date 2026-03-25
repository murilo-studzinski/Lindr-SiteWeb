<?php
session_start();
require 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Não logado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Método não permitido']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$other_user_id = $_POST['user_id'] ?? null;

if (!$other_user_id) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'ID do usuário não fornecido']);
    exit;
}

try {
    // Remover like
    $stmt = $conn->prepare("DELETE FROM likes WHERE usuario_id = ? AND liked_id = ?");
    $stmt->execute([$usuario_id, $other_user_id]);
    
    // Verificar se era um match e remover da tabela matches também
    $stmt = $conn->prepare("DELETE FROM matches WHERE (usuario1_id = ? AND usuario2_id = ?) OR (usuario1_id = ? AND usuario2_id = ?)");
    $stmt->execute([$usuario_id, $other_user_id, $other_user_id, $usuario_id]);
    
    // Remover conversa se existir
    $conversa_id = "conv_{$usuario_id}_{$other_user_id}";
    $stmt = $conn->prepare("DELETE FROM conversas WHERE id = ?");
    $stmt->execute([$conversa_id]);
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Like removido com sucesso']);
    
} catch (PDOException $e) {
    error_log("❌ Erro ao remover like: " . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Erro ao remover like']);
}
?>