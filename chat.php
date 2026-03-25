<?php
session_start();
require_once 'chat_functions.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// ID da pessoa com quem quer falar
$outro_id = $_GET['user'] ?? null;

if ($outro_id) {
    // cria ou busca conversa
    $conversa_id = getOrCreateConversa($usuario_id, $outro_id);
} else {
    $conversa_id = $_GET['conversa_id'] ?? null;
}

// CORREÇÃO: Inicialização das variáveis para evitar warnings
$mensagens = [];
$outro_usuario = null; 
$conversa_atual = false; 

// se tiver conversa, pega mensagens
if ($conversa_id) {
    $mensagens = getMensagens($conversa_id);
    
    // Busca o outro usuário para o cabeçalho
    $outro_usuario = getOutroUsuario($conversa_id, $usuario_id);
    
    // Marca a conversa como atual
    $conversa_atual = true; 
}

// Enviar Mensagem
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = trim($_POST['mensagem']);
    if (!empty($texto) && $conversa_id) {
        enviarMensagem($conversa_id, $usuario_id, $texto);
        // Redireciona para evitar re-submissão
        header("Location: chat.php?conversa_id=$conversa_id");
        exit();
    }
}

// Lista conversas
$conversas = getConversasUsuario($usuario_id);
?>


<!DOCTYPE html> 
<html lang="pt-BR"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Lindr - Chat</title> 
    <link rel="stylesheet" href="style_chat.css"> 
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head> 
<body> 
    <header class="navbar">
        <div class="logo">🏳️‍🌈 Lindr</div>
        <nav class="nav-links">
            <a href="panel_usuario.php" class="nav-link">
                <i class="fas fa-home"></i> Início
            </a>
            <a href="matches.php" class="nav-link">
                <i class="fas fa-heart"></i> Matches
            </a>
            <a href="explorar.php" class="nav-link">
                <i class="fas fa-compass"></i> Explorar
            </a>
             <a href="perfil.php" class="nav-link">
            <i class="fas fa-user"></i>
            Meu Perfil
        </a>
            
        </nav>
    </header>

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
                </div> 
            <?php else: ?> 
                <?php foreach ($conversas as $conversa): ?> 
                    <a href="chat.php?conversa_id=<?php echo $conversa['conversa_id']; ?>" 
                       class="conversa-item <?php echo ($conversa_id == $conversa['conversa_id']) ? 'active' : ''; ?>"> 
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
                        <?php if (isset($conversa['nao_lidas']) && $conversa['nao_lidas'] > 0): ?> 
                            <div class="conversa-unread"> 
                                <?php echo $conversa['nao_lidas']; ?> 
                            </div> 
                        <?php endif; ?> 
                    </a> 
                <?php endforeach; ?> 
            <?php endif; ?> 
        </div> 
        
        <div class="chat-area"> 
            <?php if ($conversa_atual && $outro_usuario): ?> 
                <div class="messages-container" id="messages-container"> 
                    <?php if (empty($mensagens)): ?> 
                        <div class="empty-chat"> 
                            <div class="empty-icon">💬</div> 
                            <h3 class="empty-title">Nenhuma mensagem ainda</h3> 
                            <p class="empty-text">Envie a primeira mensagem para começar a conversa!</p> 
                        </div> 
                    <?php else: ?> 
                        <?php foreach ($mensagens as $mensagem): ?> 
                            <div class="message <?php echo $mensagem['remetente_id'] == $usuario_id ? 'sent' : 'received'; ?>"> 
                                <div class="message-text"><?php echo htmlspecialchars($mensagem['mensagem']); ?></div> 
                                <div class="message-time"> 
                                    <?php echo date('H:i', strtotime($mensagem['data_envio'])); ?> </div> 
                            </div> 
                        <?php endforeach; ?> 
                    <?php endif; ?> 
                </div> 
                
                <form method="POST" class="message-input-area"> 
                    <input type="text" name="mensagem" class="message-input" placeholder="Digite uma mensagem..." required> 
                    <button type="submit" class="send-btn">Enviar</button> 
                </form> 
            <?php else: ?> 
                <div class="empty-chat"> 
                    <div class="empty-icon">💭</div> 
                    <h3 class="empty-title">Selecione uma conversa</h3> 
                    <p class="empty-text">Escolha uma conversa para começar a trocar mensagens</p> 
                </div> 
            <?php endif; ?> 
        </div> 
    </div> 

    <script> 
        // Rolagem automática para a última mensagem 
        function scrollToBottom() { 
            const container = document.getElementById('messages-container'); 
            if (container) { 
                container.scrollTop = container.scrollHeight; 
            } 
        } 
        
        // Rolagem para baixo quando a página carrega 
        document.addEventListener('DOMContentLoaded', function() { 
            scrollToBottom(); 
        }); 
    </script> 
</body> 
</html>