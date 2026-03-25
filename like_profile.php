<?php
session_start();
require 'config.php';

header('Content-Type: application/json');

error_log("🎯 LIKE - Usuario: " . $_SESSION['usuario_id']);

if (!isset($_POST['liked_user_id']) || !isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$usuario_id = (int)$_SESSION['usuario_id'];
$liked_user_id = (int)$_POST['liked_user_id'];

error_log("💕 Like: $usuario_id → $liked_user_id");

try {
    // VERIFICAR existência dos usuários
    $sql_check = "SELECT id FROM usuarios WHERE id IN (?, ?)";
    $stmt = $conn->prepare($sql_check);
    $stmt->execute([$usuario_id, $liked_user_id]);
    
    if ($stmt->rowCount() !== 2) {
        echo json_encode(['success' => false, 'error' => 'Usuário não encontrado']);
        exit;
    }

    // INSERIR LIKE com tratamento de duplicata
    $sql_like = "INSERT IGNORE INTO likes (usuario_id, liked_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql_like);
    $result = $stmt->execute([$usuario_id, $liked_user_id]);
    $rows_affected = $stmt->rowCount();
    
    error_log("📝 Insert - Linhas: $rows_affected");

    if ($rows_affected > 0) {
        error_log("✅ NOVO like inserido!");
        
        // VERIFICAR MATCH
        $sql_match = "SELECT COUNT(*) as total FROM likes WHERE usuario_id = ? AND liked_id = ?";
        $stmt = $conn->prepare($sql_match);
        $stmt->execute([$liked_user_id, $usuario_id]);
        $match_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($match_data['total'] > 0) {
            error_log("🎉 MATCH DETECTADO!");
            
            // CRIAR MATCH
            $user1 = min($usuario_id, $liked_user_id);
            $user2 = max($usuario_id, $liked_user_id);
            
            $sql_create_match = "INSERT IGNORE INTO matches (usuario1_id, usuario2_id, ativo) VALUES (?, ?, 1)";
            $stmt = $conn->prepare($sql_create_match);
            $stmt->execute([$user1, $user2]);
            
            echo json_encode([
                'success' => true, 
                'match' => true,
                'message' => '🎉 Deu match!'
            ]);
        } else {
            echo json_encode([
                'success' => true, 
                'match' => false,
                'message' => 'Like enviado! ✨'
            ]);
        }
    } else {
        error_log("ℹ️ Like já existia");
        echo json_encode([
            'success' => false, 
            'error' => 'Você já curtiu esta pessoa!'
        ]);
    }
    
} catch (PDOException $e) {
    error_log("💥 ERRO: " . $e->getMessage());
    echo json_encode([
        'success' => false, 
        'error' => 'Erro: ' . $e->getMessage()
    ]);
}
?>