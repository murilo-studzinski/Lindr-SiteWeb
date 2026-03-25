<?php
session_start();
// INÍCIO: Ativa o buffer de saída
ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Se já está logado, redirecionar para o painel apropriado
if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['usuario_nivel'] == 'admin') {
        header("Location: panel_admin.php");
    } else {
        header("Location: panel_usuario.php");
    }
    ob_end_flush(); // Limpa e envia o buffer
    exit;
}

require 'config.php'; // Certifique-se de que este arquivo conecta ao banco

// Processar formulário se for POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['email']) || empty($_POST['senha'])) {
        $erro = "Preencha todos os campos!";
    } else {
        $email = trim(strtolower($_POST['email'])); // Limpa e padroniza para minúsculo
        $senha = $_POST['senha'];

        try {
            // 1. Buscar usuário
            $sql = "SELECT id, nome, email, senha, tipo, foto_perfil FROM usuarios WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$email]);
    
            if ($stmt->rowCount() > 0) {
                $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                $hash_do_banco = $usuario['senha']; // O hash criptografado

                // 2. CORREÇÃO: Usar password_verify() para comparar a senha pura com o hash
                if (password_verify($senha, $hash_do_banco)) {
                    // Login bem-sucedido
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['usuario_nivel'] = $usuario['tipo'];
                    $_SESSION['usuario_foto'] = $usuario['foto_perfil'] ?? null; // Adicionado foto
                    
                    // Redirecionar conforme o tipo de usuário
                    if ($usuario['tipo'] == 'admin') {
                        header("Location: panel_admin.php");
                    } else {
                        header("Location: panel_usuario.php");
                    }
                    ob_end_flush();
                    exit;
                } else {
                    // Senha incorreta
                    $erro = "E-mail ou senha incorretos!"; // Mensagem segura
                }
            } else {
                // Usuário não encontrado
                $erro = "E-mail ou senha incorretos!"; // Mensagem segura
            }
        } catch (PDOException $e) {
            $erro = "Erro ao tentar conectar com o banco de dados. Tente novamente.";
            // Para debug, você pode usar: $erro = "Erro: " . $e->getMessage();
        }
    }
}
// FIM: Envia o buffer se não houve redirecionamento (para exibir o HTML)
ob_end_flush(); 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lindr – Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Raleway", sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #481085, #8c2eca);
    }

    .container {
      display: flex;
      width: 80%;
      max-width: 1875px;
      height: 600px;
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
    }

    /* Lado esquerdo (ainda sem logo) */
    .left-side {
      flex: 1;
      /* Efeito de faixas diagonais nubladas */
      background: linear-gradient(
        120deg,
       
        #3b0a91 12%,   /* roxo escuro */
        #3b0a91 20%,
        #ff00d4 33%,   /* magenta */
        #ff00d4 45%,
        #ff66c4 60%,   /* rosa claro */
        #ff66c4 90%,
        #ff95d6 100%
      );
      background-size: cover;
      background-blend-mode: soft-light;
      color: white;
      display: flex;
      justify-content: center;
      text-align: center;
      flex-direction: column;
      padding: 40px;
      position: relative;
    }

    /* Efeito nublado suave com sobreposição */
    .left-side::after {
      content: "";
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at  40%, rgba(255,255,255,0.15), transparent 60%),
                  radial-gradient(circle at 100% 70%, rgba(280,255,255,0.1), transparent 60%);
      mix-blend-mode: soft-light;
      opacity: 0.9;
    }

    .left-side img {
      width: 120px;
      margin-bottom: 20px;
      z-index: 1;
    }

    .left-side h1 {
      font-size: 6.1rem;
      margin-bottom: 10px;
      z-index: 1;
    }

    .left-side p {
      font-size: 1rem;
      opacity: 0.9;
      z-index: 1;
    }

    /* Lado direito (login) */
    .right-side {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #f7f8fa;
    }

    .login-box {
      width: 80%;
      max-width: 300px;
    }

    .login-box h2 {
      color: #481085;
      text-align: center;
      margin-bottom: 15px;
    }

    .input-group {
      margin-bottom: 15px;
    }

    label {
      font-weight: 560;
      color: #1b1b1b;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1.5px solid #ccc;
      border-radius: 8px;
      margin-top: px;
      outline: none;
      transition: 0.3s;
    }

    input:focus {
      border-color: #6a11cb;
    }

    .btn {
      width: 100%;
      padding: 10px;
      background: linear-gradient(135deg,  #481085, #8c2eca);
      border: none;
      border-radius: 8px;
      color: rgb(255, 255, 255);
      font-weight: 700;
      cursor: pointer;
      transition: 0.3s; 
    }

    .btn:hover {
      opacity: 0.9;
    }

    .register-text {
      text-align: center;
      margin-top: 10px;
      color: #555;
    }

    .register-text a {
      color: #6a11cb;
      text-decoration: none;
      font-weight: 600;
    }

    .error-message {
      background: #fee;
      color: #c33;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      text-align: center;
      border: 1px solid #fcc;
      font-size: 14px;
    }

    .success-message {
      background: #dfd;
      color: #363;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      text-align: center;
      border: 1px solid #cfc;
      font-size: 14px;
    }

    /* Responsividade */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
        width: 95%;
      }
      
      .left-side {
        padding: 30px 20px;
      }
      
      .left-side h1 {
        font-size: 3rem;
      }
      
      .right-side {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    
    <!-- Lado Esquerdo - Logo e Branding -->
    <div class="left-side">
      <h1>Lindr</h1>
      <p>Encontros autênticos para mulheres LGBTQIA+</p>
    </div>

    <!-- Lado Direito - Formulário de Login -->
    <div class="right-side">
      <div class="login-box">
        <h2>Login 💜</h2>
        
        <?php if (isset($_GET['conta_excluida'])): ?>
          <div class="success-message">Sua conta foi excluída com sucesso!</div>
        <?php endif; ?>
        
        <?php if (isset($erro)): ?>
          <div class="error-message"><?php echo $erro; ?></div>
        <?php endif; ?>
        
        <form method="POST">
          <div class="input-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>
          </div>

          <div class="input-group">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
          </div>

          <button type="submit" class="btn">Entrar</button>

          <p class="register-text">
            Não tem conta?
            <a href="cadastro.php">Cadastre-se</a>
          </p>
        </form>
      </div>
    </div>
  </div>

  <script>
    // Efeito de entrada suave
    document.addEventListener("DOMContentLoaded", () => {
      const container = document.querySelector(".container");
      
      container.style.opacity = "0";
      container.style.transform = "translateY(20px)";
      
      setTimeout(() => {
        container.style.transition = "all 0.8s ease";
        container.style.opacity = "1";
        container.style.transform = "translateY(0)";
      }, 150);

      // Efeito de saída ao clicar em "Cadastre-se"
      const linkCadastro = document.querySelector(".register-text a");
      linkCadastro.addEventListener("click", (e) => {
        e.preventDefault();
        
        container.style.opacity = "0";
        container.style.transform = "translateY(-40px)";
        
        setTimeout(() => {
          window.location.href = "cadastro.php";
        }, 500);
      });
    });
  </script>
</body>
</html>