<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['login_erro'] = "Método de envio inválido!";
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

if (empty($_POST['email']) || empty($_POST['senha'])) {
    $_SESSION['login_erro'] = "Preencha todos os campos!";
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

$email = trim($_POST['email']);
$senha = $_POST['senha'];

try {
    // VERIFICAR CREDENCIAIS
    $sql = "SELECT id, nome, email, senha, tipo FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() == 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($senha === $usuario['senha']) {
            // Login bem-sucedido
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_nivel'] = $usuario['tipo'];
            
            // Redirecionar conforme o tipo de usuário
            if ($usuario['tipo'] == 'admin') {
                echo "<script>window.location.href = 'panel_admin.php';</script>";
            } else {
                echo "<script>window.location.href = 'panel_usuario.php';</script>";
            }
            exit;
        } else {
            $_SESSION['login_erro'] = "Senha incorreta!";
            echo "<script>window.location.href = 'login.php';</script>";
            exit;
        }
    } else {
        $_SESSION['login_erro'] = "Usuário não encontrado!";
        echo "<script>window.location.href = 'login.php';</script>";
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['login_erro'] = "Erro no banco de dados: " . $e->getMessage();
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}
?>