<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindr - Painel do Usuário</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700&display=swap');
        
        :root {
            --roxo-principal: #6921a8;
            --roxo-claro: #8b39d9;
            --roxo-escuro: #481085;
            --branco: #ffffff;
            --roxo-suave: #f0e6ff;
        }
        
        body {
            font-family: 'Raleway', sans-serif;
            background: linear-gradient(135deg, var(--roxo-escuro), var(--roxo-claro));
            color: white;
            text-align: center;
            padding: 50px;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .welcome-box {
            background: var(--branco);
            color: var(--roxo-escuro);
            padding: 50px 40px;
            border-radius: 20px;
            display: inline-block;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 3px solid var(--roxo-suave);
            max-width: 500px;
            width: 90%;
        }
        
        .welcome-box h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: var(--roxo-principal);
            font-weight: 700;
        }
        
        .welcome-box h2 {
            font-size: 1.8em;
            margin-bottom: 15px;
            color: var(--roxo-claro);
            font-weight: 600;
        }
        
        .welcome-box p {
            font-size: 1.2em;
            margin-bottom: 30px;
            color: #666;
            line-height: 1.6;
        }
        
        .user-info {
            background: var(--roxo-suave);
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            border-left: 4px solid var(--roxo-claro);
        }
        
        .user-info p {
            margin: 10px 0;
            color: var(--roxo-escuro);
            font-weight: 500;
        }
        
        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--roxo-claro), var(--roxo-principal));
            color: var(--branco);
            padding: 15px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 57, 217, 0.4);
        }
        
        .btn-logout:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(139, 57, 217, 0.6);
            background: linear-gradient(135deg, var(--roxo-principal), var(--roxo-escuro));
        }
        
        .icon-heart {
            color: #e91e63;
            font-size: 1.3em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .welcome-message {
            font-size: 1.1em;
            margin-bottom: 25px;
            color: var(--roxo-principal);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Bem-vinda ao Lindr! <span class="icon-heart">💜</span></h1>
        <h2>Olá, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
        
        <div class="welcome-message">
            Seu cadastro foi realizado com sucesso.
        </div>
        
        <div class="user-info">
            <p><i class="fas fa-user"></i> Bem-vinda, <?php echo $_SESSION['usuario_nome']; ?>! 🎉</p>
            <p><i class="fas fa-id-card"></i> Seu ID: <?php echo $_SESSION['usuario_id']; ?></p>
        </div>
        
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i>
            Sair da Conta
        </a>
    </div>
</body>
</html>