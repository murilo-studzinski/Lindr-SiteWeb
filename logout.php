<?php
session_start();

// Destruir todas as variáveis de sessão
$_SESSION = array();

// Se deseja destruir a sessão completamente, apague também o cookie de sessão.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir a sessão
session_destroy();

// Redirecionar para a página de login com mensagem
session_start();
$_SESSION['success_message'] = "Você saiu da sua conta com sucesso!";
header("Location: login.php");
exit();
?>