<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar se o usuário é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nivel'] != 'admin') {
    header("Location: login.php");
    exit;
}

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['admin_erro'] = "Método de envio inválido!";
    header("Location: panel_admin.php");
    exit;
}

if (!isset($_POST['id']) || empty($_POST['id'])) {
    $_SESSION['admin_erro'] = "ID do usuário não especificado!";
    header("Location: panel_admin.php");
    exit;
}

$usuario_id = $_POST['id'];

// Não permitir que o admin exclua a própria conta
if ($usuario_id == $_SESSION['usuario_id']) {
    $_SESSION['admin_erro'] = "Você não pode excluir sua própria conta pelo painel administrativo!";
    header("Location: panel_admin.php");
    exit;
}

// Verificar se o usuário existe
$sqlCheck = "SELECT id FROM usuarios WHERE id = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->execute([$usuario_id]);

if ($stmtCheck->rowCount() == 0) {
    $_SESSION['admin_erro'] = "Usuário não encontrado!";
    header("Location: panel_admin.php");
    exit;
}

// Excluir o usuário
$sqlDelete = "DELETE FROM usuarios WHERE id = ?";
$stmtDelete = $conn->prepare($sqlDelete);

if ($stmtDelete->execute([$usuario_id])) {
    $_SESSION['admin_sucesso'] = "Usuário excluído com sucesso!";
    header("Location: panel_admin.php");
    exit;
} else {
    $erro_info = $stmtDelete->errorInfo();
    $_SESSION['admin_erro'] = "Erro ao excluir usuário: " . $erro_info[2];
    header("Location: panel_admin.php");
    exit;
}
?>