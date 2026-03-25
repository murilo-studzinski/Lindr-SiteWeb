<?php
session_start();
require 'config.php';

header('Content-Type: application/json');

error_log("=== DISLIKE PROFILE DEBUG ===");
error_log("Usuario ID: " . ($_SESSION['usuario_id'] ?? 'NULL'));
error_log("POST Data: " . print_r($_POST, true));

if (!isset($_POST['disliked_user_id']) || !isset($_SESSION['usuario_id'])) {
    error_log("❌ Dados incompletos");
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$disliked_user_id = $_POST['disliked_user_id'];

error_log("👎 Registrando dislike: $usuario_id → $disliked_user_id");

try {
    // Registrar dislike
    $sql_dislike = "INSERT INTO dislikes (usuario_id, disliked_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql_dislike);
    $result = $stmt->execute([$usuario_id, $disliked_user_id]);
    $rows_affected = $stmt->rowCount();
    
    error_log("📝 Insert executado: " . ($result ? 'SUCESSO' : 'FALHA') . ", Linhas: $rows_affected");
    
    if ($result && $rows_affected > 0) {
        error_log("✅ Dislike registrado com sucesso!");
        echo json_encode([
            'success' => true, 
            'message' => 'Like removido!',
            'debug' => 'dislike_registrado'
        ]);
    } else {
        error_log("❌ Nenhuma linha afetada - possível duplicata");
        echo json_encode([
            'success' => false, 
            'error' => 'Erro ao registrar dislike',
            'debug' => 'nenhuma_linha_afetada'
        ]);
    }
    
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        error_log("ℹ️ Dislike duplicado");
        echo json_encode([
            'success' => false, 
            'error' => 'Você já removeu este like antes',
            'debug' => 'dislike_duplicado'
        ]);
    } else {
        error_log("❌ ERRO PDO: " . $e->getMessage());
        echo json_encode([
            'success' => false, 
            'error' => 'Erro: ' . $e->getMessage(),
            'debug' => 'erro_pdo'
        ]);
    }
}

error_log("=== FIM DISLIKE ===");
?>