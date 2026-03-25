<?php
session_start();
echo "<h2>Resetando Senha do Admin</h2>";

require 'config.php';

// Definir senha nova
$nova_senha = "admin123";

echo "Nova senha: <strong>" . $nova_senha . "</strong><br>";

// Verificar se existe admin
$sql_check = "SELECT id, nome, email FROM usuarios WHERE tipo = 'admin' LIMIT 1";
$result = $conn->query($sql_check);

if ($result->rowCount() > 0) {
    $admin = $result->fetch(PDO::FETCH_ASSOC);
    echo "Admin encontrado: " . $admin['nome'] . " (" . $admin['email'] . ")<br>";
    
    // Atualizar senha
    $sql_update = "UPDATE usuarios SET senha = ? WHERE id = ?";
    $stmt = $conn->prepare($sql_update);
    
    if ($stmt->execute([$nova_senha, $admin['id']])) {
        echo "✅ <strong>Senha do admin resetada com sucesso!</strong><br><br>";
        echo "<h3>Credenciais:</h3>";
        echo "E-mail: <strong>" . $admin['email'] . "</strong><br>";
        echo "Senha: <strong>" . $nova_senha . "</strong><br><br>";
        echo "<a href='login.php' style='background: #6921a8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Fazer Login Agora</a>";
    } else {
        echo "❌ Erro ao resetar senha!";
    }
} else {
    echo "❌ Nenhum admin encontrado!<br>";
    
    // Criar admin se não existir
    echo "Criando novo admin...<br>";
    
    $sql_insert = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, 'admin')";
    $stmt = $conn->prepare($sql_insert);
    $nome = "Administrador";
    $email = "admin@lindr.com";
    
    if ($stmt->execute([$nome, $email, $nova_senha])) {
        echo "✅ <strong>Admin criado com sucesso!</strong><br><br>";
        echo "<h3>Credenciais:</h3>";
        echo "E-mail: <strong>admin@lindr.com</strong><br>";
        echo "Senha: <strong>" . $nova_senha . "</strong><br><br>";
        echo "<a href='login.php' style='background: #6921a8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Fazer Login Agora</a>";
    } else {
        echo "❌ Erro ao criar admin!";
    }
}
?>