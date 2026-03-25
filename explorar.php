<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';

$usuario_id = $_SESSION['usuario_id'];

// Query SUPER SIMPLES - Ignora completamente likes/dislikes
$sql = "SELECT id, nome, cidade, estado, data_nascimento, foto_perfil 
        FROM usuarios 
        WHERE id != ? 
        AND id > 1  -- Exclui o admin (ID 1)
        ORDER BY RAND() 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->execute([$usuario_id]);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// DEBUG FORÇADO
echo "";
foreach($usuarios as $user) {
    echo "";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindr - Explorar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --roxo-principal: #6921a8;
            --roxo-claro: #8b39d9;
            --roxo-escuro: #481085;
            --branco: #ffffff;
            --verde: #4CAF50;
            --vermelho: #f44336;
            --cinza-claro: #f5f5f5;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Raleway', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--roxo-escuro), var(--roxo-claro));
            color: white;
            min-height: 100vh;
            touch-action: pan-y;
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-size: 1.8em;
            font-weight: bold;
            color: var(--roxo-principal);
        }
        
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .nav-link {
            color: var(--roxo-principal);
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .nav-link:hover {
            background: var(--roxo-principal);
            color: white;
        }
        
        /* Container principal */
        .explore-container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            height: calc(100vh - 80px);
            display: flex;
            flex-direction: column;
        }
        
        /* Card de perfil */
        .profile-card {
            flex: 1;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            position: relative;
            margin-bottom: 20px;
            transition: transform 0.3s, opacity 0.3s;
        }
        
        .profile-image {
            width: 100%;
            height: 65%;
            background: linear-gradient(135deg, var(--roxo-claro), var(--roxo-principal));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4em;
            overflow: hidden;
        }
        
        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-info {
            padding: 20px;
            color: #333;
        }
        
        .profile-name {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--roxo-escuro);
        }
        
        .profile-details {
            color: #666;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .profile-details i {
            color: var(--roxo-claro);
        }
        
        .profile-bio {
            margin-top: 10px;
            color: #777;
            font-size: 0.9em;
            line-height: 1.4;
        }
        
        /* Ações */
        .actions {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
        }
        
        .action-btn {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .dislike-btn {
            background: var(--branco);
            color: var(--vermelho);
            border: 3px solid var(--vermelho);
        }
        
        .like-btn {
            background: var(--branco);
            color: var(--verde);
            border: 3px solid var(--verde);
        }
        
        .action-btn:hover {
            transform: scale(1.1);
        }
        
        .dislike-btn:hover {
            background: var(--vermelho);
            color: white;
        }
        
        .like-btn:hover {
            background: var(--verde);
            color: white;
        }
        
        /* Indicadores */
        .indicators {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transition: all 0.3s;
        }
        
        .indicator.active {
            background: white;
            transform: scale(1.2);
        }
        
        /* Sem mais perfis */
        .no-profiles {
            text-align: center;
            padding: 40px 20px;
            color: white;
        }
        
        .no-profiles i {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.7;
        }
        
        .no-profiles h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        
        .no-profiles p {
            opacity: 0.8;
            margin-bottom: 20px;
        }
        
        .btn-refresh {
            background: white;
            color: var(--roxo-principal);
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-refresh:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
        }
        
        /* Efeitos de swipe */
        .swipe-right {
            transform: translateX(200px) rotate(30deg);
            opacity: 0;
            transition: all 0.5s ease;
        }
        
        .swipe-left {
            transform: translateX(-200px) rotate(-30deg);
            opacity: 0;
            transition: all 0.5s ease;
        }
        
        /* Debug info */
        .debug-info {
            background: rgba(0,0,0,0.5);
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 12px;
        }
        
        /* Responsividade */
        @media (max-width: 480px) {
            .explore-container {
                padding: 10px;
            }
            
            .navbar {
                padding: 15px 20px;
            }
            
            .action-btn {
                width: 60px;
                height: 60px;
            }
        }
    </style>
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
           
            <a href="chat.php" class="nav-link">
                <i class="fas fa-comments"></i> Conversas
            </a>
             <a href="perfil.php" class="nav-link">
            <i class="fas fa-user"></i>
            Meu Perfil
        </a>
        </nav>
    </header>

    <main class="explore-container">
        
           
        </div>

        <?php if (empty($usuarios)): ?>
            <div class="no-profiles">
                <i class="fas fa-heart-broken"></i>
                <h3>Acabaram os perfis!</h3>
                <p>Nenhum usuário encontrado no momento.</p>
                <button class="btn-refresh" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt"></i> Atualizar
                </button>
            </div>
        <?php else: ?>
            <div id="profilesContainer">
                <?php foreach($usuarios as $index => $usuario): 
                    $idade = date_diff(date_create($usuario['data_nascimento']), date_create('today'))->y;
                    $bio = 'Apaixonada por conexões genuínas e encontros especiais. Adoro conversar, sair para tomar um café e conhecer pessoas incríveis.';
                ?>
                    <div class="profile-card" data-userid="<?php echo $usuario['id']; ?>" style="<?php echo $index > 0 ? 'display: none;' : ''; ?>">
                        <div class="profile-image">
                            <?php 
                            // CORREÇÃO: A verificação file_exists() foi removida pois é não confiável.
                            // Agora, a lógica confia no caminho do banco de dados e usa o onerror do navegador para o fallback.
                            if (!empty($usuario['foto_perfil'])): 
                            ?>
                                <img src="<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" 
                                     alt="<?php echo htmlspecialchars($usuario['nome']); ?>"
                                     onerror="this.outerHTML = '<i class=\'fas fa-user-circle\'></i>';">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                        </div>
                        <div class="profile-info">
                            <h2 class="profile-name"><?php echo htmlspecialchars($usuario['nome']); ?>, <?php echo $idade; ?></h2>
                            <div class="profile-details">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo htmlspecialchars($usuario['cidade']) . ' - ' . htmlspecialchars($usuario['estado']); ?></span>
                            </div>
                            <div class="profile-details">
                                <i class="fas fa-birthday-cake"></i>
                                <span><?php echo $idade; ?> anos</span>
                            </div>
                            <p class="profile-bio">
                                <?php echo htmlspecialchars($bio); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="indicators" id="indicators">
                <?php foreach($usuarios as $index => $usuario): ?>
                    <div class="indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-index="<?php echo $index; ?>"></div>
                <?php endforeach; ?>
            </div>

            <div class="actions">
                <button class="action-btn dislike-btn" id="dislikeBtn">
                    <i class="fas fa-times"></i>
                </button>
                <button class="action-btn like-btn" id="likeBtn">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        <?php endif; ?>
    </main>

    <script>
     
    // DEBUG
    console.log("🚀 Explorar carregado!");
    console.log("📊 Total de perfis: <?php echo count($usuarios); ?>");

    let currentProfileIndex = 0;
    let profiles = document.querySelectorAll('.profile-card');
    let indicators = document.querySelectorAll('.indicator');
    const dislikeBtn = document.getElementById('dislikeBtn');
    const likeBtn = document.getElementById('likeBtn');
    const profilesContainer = document.getElementById('profilesContainer');

    console.log("👤 Perfis no DOM:", profiles.length);

    function updateIndicators() {
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentProfileIndex);
        });
    }

    function showNextProfile() {
        console.log("➡️ Mostrando próximo perfil. Atual:", currentProfileIndex);
        
        if (profiles[currentProfileIndex]) {
            profiles[currentProfileIndex].style.display = 'none';
        }
        currentProfileIndex++;
        
        if (currentProfileIndex < profiles.length) {
            profiles[currentProfileIndex].style.display = 'block';
            updateIndicators();
            console.log("✅ Mostrando perfil", currentProfileIndex);
        } else {
            console.log("❌ Acabaram os perfis");
            showNoProfilesMessage();
        }
    }

    function showNoProfilesMessage() {
        profilesContainer.innerHTML = `
            <div class="no-profiles">
                <i class="fas fa-heart-broken"></i>
                <h3>Acabaram os perfis!</h3>
                <p>Volte mais tarde para conhecer novas pessoas</p>
                <button class="btn-refresh" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt"></i> Atualizar
                </button>
            </div>
        `;
        document.querySelector('.actions').style.display = 'none';
        document.querySelector('.indicators').style.display = 'none';
    }

    function likeProfile(userId) {
        console.log("❤️ Enviando LIKE para usuário:", userId);
        
        const currentProfile = profiles[currentProfileIndex];
        if (!currentProfile) {
            console.log("❌ Nenhum perfil ativo");
            return;
        }
        
        // Efeito visual
        currentProfile.classList.add('swipe-right');
        
        // Enviar para o servidor
        fetch('like_profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `liked_user_id=${userId}`
        })
        .then(response => {
            console.log("📨 Resposta do servidor recebida - Status:", response.status);
            if (!response.ok) {
                throw new Error('Erro na resposta do servidor: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log("📊 Dados recebidos:", data);
            
            if (data.success) {
                if (data.match) {
                    console.log("🎉 MATCH ENCONTRADO!");
                    // Pequeno delay para mostrar o efeito visual antes do alerta
                    setTimeout(() => {
                        alert('🎉 Deu match! Vocês podem começar a conversar!');
                        // Redirecionar para matches após match
                        setTimeout(() => {
                            window.location.href = 'matches.php';
                        }, 1000);
                    }, 300);
                } else {
                    console.log("✅ Like registrado (sem match)");
                    // Continuar para próximo perfil normalmente
                    setTimeout(showNextProfile, 500);
                }
            } else {
                console.log("❌ Erro no like:", data.error);
                alert('❌ ' + (data.error || 'Erro ao enviar like'));
                // Continuar mesmo com erro
                setTimeout(showNextProfile, 500);
            }
        })
        .catch(error => {
            console.error('💥 Erro no like:', error);
            alert('💥 Erro de conexão. Tente novamente.');
            // Continuar mesmo com erro
            setTimeout(showNextProfile, 500);
        });
    }

    function dislikeProfile(userId) {
        console.log("👎 Enviando DISLIKE para usuário:", userId);
        
        const currentProfile = profiles[currentProfileIndex];
        if (!currentProfile) return;
        
        // Efeito visual
        currentProfile.classList.add('swipe-left');
        
        // Enviar para o servidor
        fetch('dislike_profile.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `disliked_user_id=${userId}`
        })
        .then(response => {
            console.log("📨 Resposta do dislike - Status:", response.status);
            if (!response.ok) {
                throw new Error('Erro na resposta do servidor: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log("📊 Dados do dislike:", data);
            
            if (data.success) {
                console.log("✅ Dislike registrado");
            } else {
                console.log("❌ Erro no dislike:", data.error);
            }
            
            // Sempre mostrar próximo perfil, mesmo com erro
            setTimeout(showNextProfile, 500);
        })
        .catch(error => {
            console.error('💥 Erro no dislike:', error);
            // Continuar mesmo com erro
            setTimeout(showNextProfile, 500);
        });
    }

    // Event listeners para os botões
    dislikeBtn.addEventListener('click', () => {
        console.log("👎 Botão DISLIKE clicado");
        if (!profiles[currentProfileIndex]) {
            console.log("❌ Nenhum perfil ativo");
            return;
        }
        const userId = profiles[currentProfileIndex].getAttribute('data-userid');
        console.log(`ID do usuário: ${userId}`);
        dislikeProfile(userId);
    });

    likeBtn.addEventListener('click', () => {
        console.log("❤️ Botão LIKE clicado");
        if (!profiles[currentProfileIndex]) {
            console.log("❌ Nenhum perfil ativo");
            return;
        }
        const userId = profiles[currentProfileIndex].getAttribute('data-userid');
        console.log(`ID do usuário: ${userId}`);
        likeProfile(userId);
    });

    // Suporte para gestos de swipe (mobile)
    let touchStartX = 0;
    let touchEndX = 0;

    function handleTouchStart(e) {
        touchStartX = e.changedTouches[0].screenX;
    }

    function handleTouchEnd(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const swipeDistance = touchEndX - touchStartX;

        if (Math.abs(swipeDistance) < swipeThreshold) return;

        if (swipeDistance > 0) {
            console.log("➡️ Swipe direito - Like");
            if (profiles[currentProfileIndex]) {
                const userId = profiles[currentProfileIndex].getAttribute('data-userid');
                likeProfile(userId);
            }
        } else {
            console.log("⬅️ Swipe esquerdo - Dislike");
            if (profiles[currentProfileIndex]) {
                const userId = profiles[currentProfileIndex].getAttribute('data-userid');
                dislikeProfile(userId);
            }
        }
    }

    // Adicionar event listeners para swipe
    document.addEventListener('touchstart', handleTouchStart, false);
    document.addEventListener('touchend', handleTouchEnd, false);

    // Inicializar
    updateIndicators();

    // Verificar se há perfis
    if (profiles.length === 0) {
        console.log("❌ Nenhum perfil encontrado");
        showNoProfilesMessage();
    } else {
        console.log("✅ Explorar inicializado com sucesso!");
        console.log("👤 Primeiro perfil:", profiles[0].getAttribute('data-userid'));
    }

    // Função global para recarregar
    window.refreshProfiles = function() {
        console.log("🔄 Recarregando perfis...");
        window.location.reload();
    }
</script>
    
</body>
</html>