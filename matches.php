<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';
require_once 'chat_functions.php';

$usuario_id = $_SESSION['usuario_id'];

// DEBUG
error_log("🔄 Matches - Buscando TODOS os likes do usuário: $usuario_id");

// BUSCAR TODOS OS LIKES DO USUÁRIO + VERIFICAR SE SÃO MATCHES
$sql = "SELECT 
            l.liked_id as other_user_id,
            u.nome as other_user_name,
            u.foto_perfil as other_user_photo,
            u.cidade as other_user_city, 
            u.estado as other_user_state,
            u.data_nascimento as other_user_birthdate,
            l.data_like,
            -- Verificar se é match (curtida recíproca)
            (SELECT COUNT(*) FROM likes l2 
             WHERE l2.usuario_id = l.liked_id AND l2.liked_id = l.usuario_id) as is_match
        FROM likes l
        JOIN usuarios u ON l.liked_id = u.id
        WHERE l.usuario_id = ?
        ORDER BY l.data_like DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->execute([$usuario_id]);
    $likes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    error_log("✅ Likes encontrados: " . count($likes));
    
    // Contar matches
    $total_matches = 0;
    foreach($likes as $like) {
        if ($like['is_match'] > 0) {
            $total_matches++;
        }
    }
    error_log("🎉 Matches confirmados: $total_matches");
    
} catch (PDOException $e) {
    error_log("❌ Erro ao buscar likes: " . $e->getMessage());
    $likes = [];
}

/**
 * Função auxiliar para calcular a idade
 * @param string $data_nascimento
 * @return int
 */
function calcularIdade($data_nascimento) {
    if (!$data_nascimento) return 0;
    $nascimento = new DateTime($data_nascimento);
    $hoje = new DateTime('today');
    return $nascimento->diff($hoje)->y;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindr - Seus Likes e Matches</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --roxo-principal: #6921a8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            min-height: 100vh;
            color: #333;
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
            display: flex;
            align-items: center;
            gap: 8px;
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
            transform: translateY(0);
        }

        /* Main Content */
        .matches-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-title {
            text-align: center;
            color: white;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .page-subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2em;
            margin-bottom: 40px;
        }

        /* Stats */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: var(--roxo-principal);
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 1.1em;
        }

        /* Likes Grid */
        .likes-grid {
            display: grid;
            /* CORREÇÃO: Força 3 colunas de largura igual para manter os cards menores */
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 50px;
        }

        .like-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
            position: relative;
        }

        .like-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .match-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #4CAF50;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            z-index: 10;
        }

        .like-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, var(--roxo-principal), #8b39d9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4em;
            overflow: hidden;
        }

        .like-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .like-info {
            padding: 20px;
        }

        .like-name {
            font-size: 1.4em;
            font-weight: 700;
            color: #6921a8;
            margin-bottom: 5px;
        }

        .like-age {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 10px;
        }

        .like-bio {
            color: #555;
            line-height: 1.5;
            margin-bottom: 15px;
            font-size: 0.9em;
        }

        .like-interests {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 15px;
        }

        .interest-tag {
            background: #f0e6ff;
            color: #6921a8;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 600;
        }

        /* Like Actions */
        .like-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-action {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-chat {
            background: #6921a8;
            color: white;
        }

        .btn-chat:hover {
            background: #5a1a90;
            transform: translateY(-2px);
        }

        .btn-remove {
            background: #f8f9fa;
            color: #666;
            border: 2px solid #e0e0e0;
        }

        .btn-remove:hover {
            background: #e9ecef;
            color: #dc3545;
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-likes {
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .empty-icon {
            font-size: 4em;
            margin-bottom: 20px;
            color: #6921a8;
        }

        .empty-title {
            font-size: 1.8em;
            color: #6921a8;
            margin-bottom: 15px;
        }

        .empty-text {
            color: #666;
            margin-bottom: 25px;
            font-size: 1.1em;
        }

        .btn-explore {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-explore:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(105, 33, 168, 0.3);
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }

            .likes-grid {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 2em;
            }

            .like-actions {
                flex-direction: column;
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
           
            <a href="explorar.php" class="nav-link">
                <i class="fas fa-compass"></i> Explorar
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

    <div class="matches-container">
        <h1 class="page-title">Seus Likes e Matches</h1>
        <p class="page-subtitle">Veja todas as pessoas que você curtiu e seus matches</p>
        
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($likes); ?></div>
                <div class="stat-label">Pessoas Curtidas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_matches; ?></div>
                <div class="stat-label">Matches Confirmados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($likes) - $total_matches; ?></div>
                <div class="stat-label">Aguardando Match</div>
            </div>
        </div>

        <?php if (empty($likes)): ?>
            <div class="empty-likes">
                <div class="empty-icon">
                    <i class="fas fa-heart-broken"></i>
                </div>
                <h2 class="empty-title">Nenhum like ainda!</h2>
                <p class="empty-text">Comece a explorar para encontrar pessoas incríveis</p>
                <a href="explorar.php" class="btn-explore">
                    <i class="fas fa-compass"></i> Explorar Pessoas
                </a>
            </div>
        <?php else: ?>
            <div class="likes-grid">
                <?php foreach($likes as $like): 
                    $idade = calcularIdade($like['other_user_birthdate']); // Usando a função auxiliar
                    $is_match = $like['is_match'] > 0;
                    $bio = 'Conecte-se para conhecer melhor esta pessoa!';
                    $data_like = date('d/m/Y H:i', strtotime($like['data_like']));
                ?>
                    <div class="like-card">
                        <?php if ($is_match): ?>
                            <div class="match-badge">
                                <i class="fas fa-heart"></i> MATCH
                            </div>
                        <?php endif; ?>
                        
                        <div class="like-image">
                            <?php 
                            // O uso de file_exists() foi mantido aqui, mas em produção, use o fallback de JS/CSS para imagens se o caminho for URL absoluta.
                            // Para caminhos relativos de servidor (como 'uploads/fotos_perfil/'), file_exists() funciona bem.
                            if (!empty($like['other_user_photo']) && file_exists($like['other_user_photo'])): 
                            ?>
                                <img src="<?php echo htmlspecialchars($like['other_user_photo']); ?>" 
                                     alt="<?php echo htmlspecialchars($like['other_user_name']); ?>">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                        </div>
                        
                        <div class="like-info">
                            <h3 class="like-name"><?php echo htmlspecialchars($like['other_user_name']); ?>, <?php echo $idade; ?></h3>
                            <p class="like-bio"><?php echo htmlspecialchars($bio); ?></p>
                            
                            <div class="like-interests">
                                <span class="interest-tag">Curtido em <?php echo $data_like; ?></span>
                                <?php if ($is_match): ?>
                                    <span class="interest-tag" style="background: #d4edda; color: #155724;">
                                        <i class="fas fa-heart"></i> Match
                                    </span>
                                <?php else: ?>
                                    <span class="interest-tag" style="background: #fff3cd; color: #856404;">
                                        <i class="fas fa-clock"></i> Aguardando
                                    </span>
                                <?php endif; ?>
                                <span class="interest-tag"><?php echo htmlspecialchars($like['other_user_city']); ?></span>
                            </div>
                            
                            <div class="like-actions">
                                <?php if ($is_match): ?>
                                    <?php
                                    // CORREÇÃO: Usa getOrCreateConversa para obter o ID de conversa real
                                    $other_user_id = $like['other_user_id'];
                                    // NOTE: A função getOrCreateConversa precisa ser definida em 'chat_functions.php' e 'config.php' precisa estar carregado.
                                    $conversa_id_real = getOrCreateConversa($usuario_id, $other_user_id);
                                    ?>
                                    <a href="chat.php?conversa_id=<?php echo $conversa_id_real; ?>" class="btn-action btn-chat">
                                        <i class="fas fa-comments"></i> Conversar
                                    </a>
                                <?php else: ?>
                                    <button class="btn-action" style="background: #95a5a6; color: white; cursor: not-allowed;">
                                        <i class="fas fa-clock"></i> Aguardando like
                                    </button>
                                <?php endif; ?>
                                
                                <button class="btn-action btn-remove" onclick="removerLike(<?php echo $like['other_user_id']; ?>)">
                                    <i class="fas fa-times"></i> Remover
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function removerLike(userId) {
            if(confirm('Tem certeza que deseja remover este like?')) {
                fetch('remover_like.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `user_id=${userId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erro ao remover like: ' + (data.error || 'Erro desconhecido'));
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao remover like');
                });
            }
        }
    </script>
</body>
</html>