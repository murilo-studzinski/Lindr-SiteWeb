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

// Capturar dados do formulário
$usuario_id = $_POST['id'];
$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$cpf = trim($_POST['cpf']);
$data_nascimento = $_POST['data_nascimento'];
$cep = trim($_POST['cep']);
$cidade = trim($_POST['cidade']);
$estado = trim($_POST['estado']);
$senha = $_POST['senha'];
$nivel = $_POST['nivel'];

// Validações
$campos_obrigatorios = ['nome', 'email', 'cpf', 'data_nascimento', 'cep', 'cidade', 'estado'];
foreach ($campos_obrigatorios as $campo) {
    if (empty($$campo)) {
        $_SESSION['admin_erro'] = "Todos os campos são obrigatórios!";
        header("Location: panel_admin.php");
        exit;
    }
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['admin_erro'] = "E-mail inválido!";
    header("Location: panel_admin.php");
    exit;
}

// Validar CPF
if (!preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpf)) {
    $_SESSION['admin_erro'] = "CPF inválido! Use o formato: 000.000.000-00";
    header("Location: panel_admin.php");
    exit;
}

// Validar idade
$idade = date_diff(date_create($data_nascimento), date_create('today'))->y;
if ($idade < 18) {
    $_SESSION['admin_erro'] = "O usuário deve ter pelo menos 18 anos!";
    header("Location: panel_admin.php");
    exit;
}

// Verificar se o email ou CPF já existe para outro usuário
$sqlCheck = "SELECT id FROM usuarios WHERE (email = ? OR cpf = ?) AND id != ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->execute([$email, $cpf, $usuario_id]);

if ($stmtCheck->rowCount() > 0) {
    $_SESSION['admin_erro'] = "Este e-mail ou CPF já está em uso por outro usuário!";
    header("Location: panel_admin.php");
    exit;
}

// Preparar a query de atualização
if (!empty($senha)) {
    if (strlen($senha) < 6) {
        $_SESSION['admin_erro'] = "A senha deve ter no mínimo 6 caracteres!";
        header("Location: panel_admin.php");
        exit;
    }
    
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ?, cpf = ?, data_nascimento = ?, cep = ?, cidade = ?, estado = ?, tipo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $success = $stmt->execute([$nome, $email, $senha_hash, $cpf, $data_nascimento, $cep, $cidade, $estado, $nivel, $usuario_id]);
} else {
    $sql = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, data_nascimento = ?, cep = ?, cidade = ?, estado = ?, tipo = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $success = $stmt->execute([$nome, $email, $cpf, $data_nascimento, $cep, $cidade, $estado, $nivel, $usuario_id]);
}

// Executar a atualização
if ($success) {
    $_SESSION['admin_sucesso'] = "Usuário atualizado com sucesso!";
    header("Location: panel_admin.php");
    exit;
} else {
    $erro_info = $stmt->errorInfo();
    $_SESSION['admin_erro'] = "Erro ao atualizar usuário: " . $erro_info[2];
    header("Location: panel_admin.php");
    exit;
}
?>