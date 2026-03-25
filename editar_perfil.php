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
    
    // Coletar dados
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $cpf = trim($_POST['cpf']);
    $data_nascimento = $_POST['data_nascimento'];
    $cep = trim($_POST['cep']);
    $cidade = trim($_POST['cidade']);
    $estado = $_POST['estado'];
    $senha = trim($_POST['senha']);
    
    // Validar dados
    if (empty($nome) || empty($email) || empty($cpf) || empty($data_nascimento) || 
        empty($cep) || empty($cidade) || empty($estado)) {
        throw new Exception("Todos os campos são obrigatórios!");
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("E-mail inválido!");
    }
    
    // Verificar se email já existe (exceto para o próprio usuário)
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $stmt->execute([$email, $usuario_id]);
    if ($stmt->rowCount() > 0) {
        throw new Exception("Este e-mail já está em uso!");
    }
    
    // Verificar se CPF já existe (exceto para o próprio usuário)
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf = ? AND id != ?");
    $stmt->execute([$cpf, $usuario_id]);
    if ($stmt->rowCount() > 0) {
        throw new Exception("Este CPF já está cadastrado!");
    }
    
    // Preparar query de atualização
    if (!empty($senha) && strlen($senha) >= 6) {
        // Atualizar com nova senha
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, data_nascimento = ?, 
                cep = ?, cidade = ?, estado = ?, senha = ? WHERE id = ?";
        $params = [$nome, $email, $cpf, $data_nascimento, $cep, $cidade, $estado, $senha_hash, $usuario_id];
    } else {
        // Atualizar sem alterar senha
        $sql = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, data_nascimento = ?, 
                cep = ?, cidade = ?, estado = ? WHERE id = ?";
        $params = [$nome, $email, $cpf, $data_nascimento, $cep, $cidade, $estado, $usuario_id];
    }
    
    $stmt = $conn->prepare($sql);
    if ($stmt->execute($params)) {
        // Atualizar dados na sessão
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_cpf'] = $cpf;
        $_SESSION['usuario_data_nascimento'] = $data_nascimento;
        $_SESSION['usuario_cep'] = $cep;
        $_SESSION['usuario_cidade'] = $cidade;
        $_SESSION['usuario_estado'] = $estado;
        
        $_SESSION['success_message'] = "Perfil atualizado com sucesso!";
    } else {
        throw new Exception("Erro ao atualizar perfil!");
    }
    
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
}

header("Location: perfil.php");
exit();

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['editar_erro'] = "Método de envio inválido!";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}

// Capturar dados do formulário
$usuario_id = $_SESSION['usuario_id'];
$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$cpf = trim($_POST['cpf']);
$data_nascimento = $_POST['data_nascimento'];
$cep = trim($_POST['cep']);
$cidade = trim($_POST['cidade']);
$estado = trim($_POST['estado']);
$senha = $_POST['senha'];

// Validações
$campos_obrigatorios = ['nome', 'email', 'cpf', 'data_nascimento', 'cep', 'cidade', 'estado'];
foreach ($campos_obrigatorios as $campo) {
    if (empty($$campo)) {
        $_SESSION['editar_erro'] = "Todos os campos são obrigatórios!";
        echo "<script>window.location.href = 'panel_usuario.php';</script>";
        exit;
    }
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['editar_erro'] = "E-mail inválido!";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}

// Validar CPF
if (!preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpf)) {
    $_SESSION['editar_erro'] = "CPF inválido! Use o formato: 000.000.000-00";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}

// Validar idade
$idade = date_diff(date_create($data_nascimento), date_create('today'))->y;
if ($idade < 18) {
    $_SESSION['editar_erro'] = "Você deve ter pelo menos 18 anos!";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}

// Verificar se o email ou CPF já existe para outro usuário
$sqlCheck = "SELECT id FROM usuarios WHERE (email = ? OR cpf = ?) AND id != ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->execute([$email, $cpf, $usuario_id]);

if ($stmtCheck->rowCount() > 0) {
    $_SESSION['editar_erro'] = "Este e-mail ou CPF já está em uso por outro usuário!";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}

// Preparar a query de atualização
if (!empty($senha)) {
    if (strlen($senha) < 6) {
        $_SESSION['editar_erro'] = "A senha deve ter no mínimo 6 caracteres!";
        echo "<script>window.location.href = 'panel_usuario.php';</script>";
        exit;
    }
    
    $sql = "UPDATE usuarios SET nome = ?, email = ?, senha = ?, cpf = ?, data_nascimento = ?, cep = ?, cidade = ?, estado = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nome, $email, $senha, $cpf, $data_nascimento, $cep, $cidade, $estado, $usuario_id]);
} else {
    $sql = "UPDATE usuarios SET nome = ?, email = ?, cpf = ?, data_nascimento = ?, cep = ?, cidade = ?, estado = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nome, $email, $cpf, $data_nascimento, $cep, $cidade, $estado, $usuario_id]);
}

// Executar a atualização
if ($stmt->rowCount() > 0) {
    // Atualizar dados na sessão
    $_SESSION['usuario_nome'] = $nome;
    $_SESSION['usuario_email'] = $email;
    $_SESSION['editar_sucesso'] = "Perfil atualizado com sucesso!";
    
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
} else {
    $_SESSION['editar_erro'] = "Nenhuma alteração foi feita ou erro ao atualizar perfil!";
    echo "<script>window.location.href = 'panel_usuario.php';</script>";
    exit;
}
?>