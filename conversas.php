<?php
session_start();
require_once 'chat_functions.php';
require_once 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// DEBUG: Verificar se usuário está logado
error_log("🔍 Conversas - Usuário ID: $usuario_id");

// Buscar conversas do usuário
$conversas = getConversasUsuario($usuario_id);

// DEBUG: Ver conversas encontradas
error_log("📨 Conversas encontradas: " . count($conversas));
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindr - Conversas</title>
    <link rel="stylesheet" href="style_chat.css">
    <style>
        .match-alert {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 15px;
            text-align: center;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            animation: fadeIn 0.5s;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .debug-info {
            background: rgba(0,0,0,0.1);
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin: 10px;
            font-size: 11px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="logo">🏳️‍🌈 Lindr</div>
        <nav class="nav-links">
            <a href="explorar.php" class="nav-link">
                <i class="fas fa-search"></i> Explorar
            </a>
            <a href="matches.php" class="nav-link">
                <i class="fas fa-heart"></i> Matches
            </a>
            <a href="conversas.php" class="nav-link">
                <i class="fas fa-comments"></i> Conversas
            </a>
            <a href="perfil.php" class="nav-link">
                <i class="fas fa-user"></i> Perfil
            </a>
        </nav>
    </header>

    <?php if (isset($_SESSION['match_success'])): ?>
        <div class="match-alert">
            💖 <?php echo $_SESSION['match_success']; ?>
            <?php unset($_SESSION['match_success']); ?>
        </div>
    <?php endif; ?>

    <div class="debug-info">
        🔍 Usuário ID: <?php echo $usuario_id; ?> | 
        Conversas: <?php echo count($conversas); ?>
    </div>

    <div class="chat-container">
        <div class="conversas-list">
            <div class="conversas-header">
                <h2>Mensagens</h2>
            </div>
            
            <?php if (empty($conversas)): ?>
                <div class="empty-chat">
                    <div class="empty-icon">💬</div>
                    <h3 class="empty-title">Nenhuma conversa</h3>
                    <p class="empty-text">Encontre matches para começar a conversar!</p>
                    <a href="matches.php" class="send-btn" style="margin-top: 20px; text-decoration: none; display: inline-block;">Ver Matches</a>
                </div>
            <?php else: ?>
                <?php foreach ($conversas as $conversa): ?>
                    <a href="chat.php?conversa_id=<?php echo $conversa['conversa_id']; ?>" class="conversa-item">
                        <img src="<?php echo htmlspecialchars($conversa['outro_usuario_foto'] ?: 'images/default-avatar.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($conversa['outro_usuario_nome']); ?>" 
                             class="conversa-avatar"
                             onerror="this.src='images/default-avatar.jpg'">
                        <div class="conversa-content">
                            <div class="conversa-name">
                                <?php echo htmlspecialchars($conversa['outro_usuario_nome']); ?>
                            </div>
                            <div class="conversa-preview">
                                <?php echo htmlspecialchars($conversa['ultima_mensagem'] ?: 'Comece uma conversa...'); ?>
                            </div>
                        </div>
                        <div class="conversa-time">
                            <?php 
                            if ($conversa['ultima_mensagem_time']) {
                                echo date('H:i', strtotime($conversa['ultima_mensagem_time']));
                            }
                            ?>
                        </div>
                        <?php if ($conversa['nao_lidas'] > 0): ?>
                            <div class="conversa-unread">
                                <?php echo $conversa['nao_lidas']; ?>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="chat-area">
            <div class="empty-chat">
                <div class="empty-icon">💭</div>
                <h3 class="empty-title">Selecione uma conversa</h3>
                <p class="empty-text">Escolha uma conversa para começar a trocar mensagens</p>
            </div>
        </div>
    </div>
</body>
</html>