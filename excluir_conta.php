<?php
session_start();
require 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Método inválido!";
    header("Location: perfil.php");
    exit();
}

try {
    $usuario_id = $_SESSION['usuario_id'];
    $senha = $_POST['senha'];
    
    // Verificar senha
    $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $hash_senha = $stmt->fetchColumn();
    
    if (!password_verify($senha, $hash_senha)) {
        throw new Exception("Senha incorreta!");
    }
    
    // Buscar foto para deletar
    $stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    $foto = $stmt->fetchColumn();
    
    // Deletar foto do servidor
    if ($foto && file_exists($foto)) {
        unlink($foto);
    }
    
    // Deletar usuário do banco
    $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$usuario_id]);
    
    // Limpar sessão
    session_destroy();
    
    // Redirecionar para login com mensagem
    session_start();
    $_SESSION['success_message'] = "Sua conta foi excluída com sucesso!";
    header("Location: login.php");
    exit();
    
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
    header("Location: perfil.php");
    exit();
}
?>