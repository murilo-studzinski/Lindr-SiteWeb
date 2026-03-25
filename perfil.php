<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

// Conectar ao banco de dados
require 'config.php';

// Buscar dados do usuário
try {
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
    
    // Atualizar dados da sessão
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_cpf'] = $usuario['cpf'];
    $_SESSION['usuario_data_nascimento'] = $usuario['data_nascimento'];
    $_SESSION['usuario_cep'] = $usuario['cep'];
    $_SESSION['usuario_cidade'] = $usuario['cidade'];
    $_SESSION['usuario_estado'] = $usuario['estado'];
    $_SESSION['usuario_nivel'] = $usuario['tipo'];
    $_SESSION['usuario_foto'] = $usuario['foto_perfil'];
 
    
} catch (PDOException $e) {
    die("Erro ao carregar dados do usuário: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Lindr</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --roxo-principal: #6921a8;
            --roxo-claro: #8b39d9;
            --roxo-escuro: #481085;
            --roxo-suave: #9c6bce;
            --roxo-pastel: #d9c2ff;
            --branco: #ffffff;
            --verde: #4CAF50;
            --vermelho: #f44336;
            --cinza-claro: #f5f5f5;
            --cinza-escuro: #333333;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f0f2f5;
            color: var(--cinza-escuro);
            min-height: 100vh;
        }
        
        /* Navbar IGUAL à do explore */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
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
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link:hover {
            background: var(--roxo-principal);
            color: white;
        }
        
        /* Container principal */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        /* Layout do Perfil */
        .profile-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
        }
        
        /* Sidebar */
        .sidebar {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
        }
        
        /* Foto Quadrada */
        .profile-photo-section {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .profile-photo-container {
            width: 250px;
            height: 250px;
            margin: 0 auto 20px;
            border-radius: 15px;
            overflow: hidden;
            border: 5px solid white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            position: relative;
            background: linear-gradient(135deg, var(--roxo-escuro), var(--roxo-claro));
        }
        
        .profile-photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .profile-photo-container i {
            font-size: 5rem;
            color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .profile-photo-container.has-photo i {
            display: none;
        }
        
        .profile-photo-container.has-photo img {
            display: block;
        }
        
        .upload-btn {
            background: linear-gradient(135deg, var(--roxo-principal), var(--roxo-claro));
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 600;
            width: 100%;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .upload-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
        }
        
        /* Info Cards */
        .info-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .info-card h3 {
            color: var(--roxo-principal);
            margin-bottom: 20px;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--cinza-claro);
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--cinza-claro);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-item i {
            color: var(--roxo-claro);
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-content label {
            display: block;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .info-content span {
            display: block;
            color: var(--cinza-escuro);
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .account-badge {
            display: inline-block;
            padding: 5px 15px;
            background: #e3f2fd;
            color: #1976d2;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-top: 5px;
        }
        
        .account-badge.admin {
            background: #fce4ec;
            color: #c2185b;
        }
        
        /* Botões de Ação */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 30px;
        }
        
        .action-btn {
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .edit-btn {
            background: linear-gradient(135deg, var(--verde), #45a049);
            color: white;
        }
        
        .edit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }
        
        .delete-btn {
            background: linear-gradient(135deg, var(--vermelho), #d32f2f);
            color: white;
        }
        
        .delete-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
        }
        
        .logout-btn {
            background: linear-gradient(135deg, var(--roxo-suave), var(--roxo-claro));
            color: white;
            text-decoration: none;
            text-align: center;
        }
        
        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(139, 57, 217, 0.3);
        }
        
        /* Alertas */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--roxo-principal), var(--roxo-claro));
            color: white;
            padding: 25px 30px;
            border-radius: 20px 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            font-size: 1.8rem;
            font-weight: 600;
        }
        
        .close-modal {
            font-size: 28px;
            cursor: pointer;
            color: white;
            line-height: 1;
            transition: transform 0.3s;
        }
        
        .close-modal:hover {
            transform: rotate(90deg);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        /* Modal de Confirmação de Logout */
        .logout-confirmation {
            text-align: center;
            padding: 20px 0;
        }
        
        .logout-confirmation i {
            font-size: 4rem;
            color: var(--roxo-claro);
            margin-bottom: 20px;
        }
        
        .logout-confirmation h3 {
            color: var(--roxo-principal);
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .logout-confirmation p {
            color: #666;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        
        .logout-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        
        .btn-cancel-logout {
            background: var(--cinza-claro);
            color: #666;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-cancel-logout:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .btn-confirm-logout {
            background: linear-gradient(135deg, var(--roxo-claro), var(--roxo-principal));
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-confirm-logout:hover {
            background: linear-gradient(135deg, var(--roxo-principal), var(--roxo-claro));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 57, 217, 0.3);
        }
        
        /* Formulário */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: var(--cinza-escuro);
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            background: white;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--roxo-claro);
            outline: none;
            box-shadow: 0 0 0 3px rgba(139, 57, 217, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--cinza-claro);
        }
        
        .btn-cancel,
        .btn-save,
        .btn-delete {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-cancel {
            background: var(--cinza-claro);
            color: #666;
        }
        
        .btn-cancel:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
        }
        
        .btn-save {
            background: linear-gradient(135deg, var(--verde), #45a049);
            color: white;
        }
        
        .btn-save:hover {
            background: linear-gradient(135deg, #45a049, var(--verde));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, var(--vermelho), #d32f2f);
            color: white;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #d32f2f, var(--vermelho));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
        }
        
        /* Responsividade */
        @media (max-width: 1024px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                max-width: 600px;
                margin: 0 auto;
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            
            .logo {
                font-size: 1.5rem;
            }
            
            .nav-link {
                padding: 6px 12px;
                font-size: 0.9rem;
            }
            
            .container {
                padding: 0 15px;
                margin: 20px auto;
            }
            
            .profile-photo-container {
                width: 200px;
                height: 200px;
            }
            
            .modal-content {
                max-width: 95%;
            }
            
            .modal-body {
                padding: 20px;
            }
            
            .logout-actions {
                flex-direction: column;
            }
        }
        
        @media (max-width: 480px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 15px;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }
            
            .nav-link {
                padding: 6px 10px;
                font-size: 0.85rem;
            }
            
            .profile-photo-container {
                width: 180px;
                height: 180px;
            }
            
            .info-card {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar IGUAL ao explore -->
    <header class="navbar">
        <div class="logo">🏳️‍🌈 Lindr</div>
        <nav class="nav-links">
            <a href="panel_usuario.php" class="nav-link">
                <i class="fas fa-home"></i> Início
            </a>
            <a href="explore.php" class="nav-link">
                <i class="fas fa-search"></i> Explorar
            </a>
            <a href="matches.php" class="nav-link">
                <i class="fas fa-heart"></i> Matches
            </a>
            <a href="chat.php" class="nav-link">
                <i class="fas fa-comments"></i> Conversas
            </a>
         
        </nav>
    </header>

    <div class="container">
        <!-- Alertas -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success_message']; ?></span>
                <?php unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $_SESSION['error_message']; ?></span>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <div class="profile-layout">
            <!-- Sidebar com Foto Quadrada -->
            <div class="sidebar">
                <div class="profile-photo-section">
                    <div class="profile-photo-container <?php echo !empty($_SESSION['usuario_foto']) ? 'has-photo' : ''; ?>" id="profilePhoto">
                        <?php if (!empty($_SESSION['usuario_foto'])): ?>
                            <img src="<?php echo htmlspecialchars($_SESSION['usuario_foto']); ?>" alt="Foto de perfil" id="currentPhoto">
                        <?php endif; ?>
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <button class="upload-btn" onclick="openPhotoModal()">
                        <i class="fas fa-camera"></i>
                        Alterar Foto
                    </button>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-id-badge"></i> Identificação</h3>
                    <div class="info-item">
                        <i class="fas fa-hashtag"></i>
                        <div class="info-content">
                            <label>ID do Usuário</label>
                            <span>#<?php echo $_SESSION['usuario_id']; ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-user-tag"></i>
                        <div class="info-content">
                            <label>Tipo de Conta</label>
                            <span class="account-badge <?php echo $_SESSION['usuario_nivel']; ?>">
                                <?php echo $_SESSION['usuario_nivel'] == 'admin' ? '👑 Administrador' : '👤 Usuário'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar"></i>
                        <div class="info-content">
                            <label>Membro desde</label>
                            <span><?php echo date('d/m/Y', strtotime($_SESSION['usuario_data_criacao'])); ?></span>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="action-btn edit-btn" onclick="openEditModal()">
                        <i class="fas fa-edit"></i>
                        Editar Perfil
                    </button>
                    <button class="action-btn delete-btn" onclick="openDeleteModal()">
                        <i class="fas fa-trash"></i>
                        Excluir Conta
                    </button>
                    <button class="action-btn logout-btn" onclick="openLogoutModal()">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair da Conta
                    </button>
                </div>
            </div>

            <!-- Conteúdo Principal -->
            <div class="main-content">
                <div class="info-card">
                    <h3><i class="fas fa-user"></i> Informações Pessoais</h3>
                    <div class="info-item">
                        <i class="fas fa-signature"></i>
                        <div class="info-content">
                            <label>Nome Completo</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div class="info-content">
                            <label>E-mail</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_email']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-id-card"></i>
                        <div class="info-content">
                            <label>CPF</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_cpf']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-birthday-cake"></i>
                        <div class="info-content">
                            <label>Data de Nascimento</label>
                            <span><?php echo date('d/m/Y', strtotime($_SESSION['usuario_data_nascimento'])); ?></span>
                        </div>
                    </div>
                </div>

                <div class="info-card">
                    <h3><i class="fas fa-map-marker-alt"></i> Localização</h3>
                    <div class="info-item">
                        <i class="fas fa-map-pin"></i>
                        <div class="info-content">
                            <label>CEP</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_cep']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-city"></i>
                        <div class="info-content">
                            <label>Cidade</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_cidade']); ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-flag"></i>
                        <div class="info-content">
                            <label>Estado</label>
                            <span><?php echo htmlspecialchars($_SESSION['usuario_estado']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload de Foto -->
    <div id="photoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-camera"></i> Alterar Foto</h2>
                <span class="close-modal" onclick="closePhotoModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="photoForm" action="upload_foto.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group" style="text-align: center;">
                        <div class="profile-photo-container" style="width: 200px; height: 200px; margin: 0 auto 20px;">
                            <?php if (!empty($_SESSION['usuario_foto'])): ?>
                                <img src="<?php echo htmlspecialchars($_SESSION['usuario_foto']); ?>" alt="Preview" id="previewImg">
                            <?php else: ?>
                                <img src="" alt="Preview" id="previewImg" style="display: none;">
                            <?php endif; ?>
                            <i class="fas fa-user-circle" id="defaultIcon"></i>
                        </div>
                        
                        <input type="file" id="photoInput" name="foto_perfil" class="file-input" accept="image/*" style="display: none;" onchange="previewImage(this)">
                        <label for="photoInput" style="display: block; background: var(--roxo-principal); color: white; padding: 14px; border-radius: 10px; text-align: center; cursor: pointer; margin-bottom: 10px; font-weight: 600;">
                            <i class="fas fa-upload"></i> Escolher Imagem
                        </label>
                        
                        <div style="color: #666; font-size: 0.9rem; margin-top: 10px;">
                            <i class="fas fa-info-circle"></i> Formatos: JPG, PNG (Máx. 5MB)
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="closePhotoModal()">Cancelar</button>
                        <button type="submit" class="btn-save">Salvar Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Perfil -->
    <div id="editProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-edit"></i> Editar Perfil</h2>
                <span class="close-modal" onclick="closeEditModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editProfileForm" action="editar_perfil.php" method="POST">
                    <div class="form-group">
                        <label for="editNome">Nome completo</label>
                        <input type="text" id="editNome" name="nome" value="<?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editEmail">E-mail</label>
                        <input type="email" id="editEmail" name="email" value="<?php echo htmlspecialchars($_SESSION['usuario_email']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="editCpf">CPF</label>
                        <input type="text" id="editCpf" name="cpf" value="<?php echo htmlspecialchars($_SESSION['usuario_cpf']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="editDataNascimento">Data de Nascimento</label>
                        <input type="date" id="editDataNascimento" name="data_nascimento" value="<?php echo $_SESSION['usuario_data_nascimento']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="editCep">CEP</label>
                        <input type="text" id="editCep" name="cep" value="<?php echo htmlspecialchars($_SESSION['usuario_cep']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="editCidade">Cidade</label>
                        <input type="text" id="editCidade" name="cidade" value="<?php echo htmlspecialchars($_SESSION['usuario_cidade']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="editEstado">Estado</label>
                        <select id="editEstado" name="estado" required>
                            <option value="">Selecione</option>
                            <?php
                            $estados = [
                                'AC' => 'Acre', 'AL' => 'Alagoas', 'AP' => 'Amapá',
                                'AM' => 'Amazonas', 'BA' => 'Bahia', 'CE' => 'Ceará',
                                'DF' => 'Distrito Federal', 'ES' => 'Espírito Santo',
                                'GO' => 'Goiás', 'MA' => 'Maranhão', 'MT' => 'Mato Grosso',
                                'MS' => 'Mato Grosso do Sul', 'MG' => 'Minas Gerais',
                                'PA' => 'Pará', 'PB' => 'Paraíba', 'PR' => 'Paraná',
                                'PE' => 'Pernambuco', 'PI' => 'Piauí', 'RJ' => 'Rio de Janeiro',
                                'RN' => 'Rio Grande do Norte', 'RS' => 'Rio Grande do Sul',
                                'RO' => 'Rondônia', 'RR' => 'Roraima', 'SC' => 'Santa Catarina',
                                'SP' => 'São Paulo', 'SE' => 'Sergipe', 'TO' => 'Tocantins'
                            ];
                            foreach ($estados as $sigla => $nome):
                            ?>
                                <option value="<?php echo $sigla; ?>" <?php echo $_SESSION['usuario_estado'] == $sigla ? 'selected' : ''; ?>>
                                    <?php echo $nome; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="editSenha">Nova senha (opcional)</label>
                        <input type="password" id="editSenha" name="senha" placeholder="Deixe em branco para manter a atual">
                        <small style="color: #666; display: block; margin-top: 5px;">
                            <i class="fas fa-info-circle"></i> Mínimo 6 caracteres
                        </small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancelar</button>
                        <button type="submit" class="btn-save">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Excluir Conta -->
    <div id="deleteProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--vermelho), #d32f2f);">
                <h2><i class="fas fa-exclamation-triangle"></i> Excluir Conta</h2>
                <span class="close-modal" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div style="text-align: center; padding: 20px; background: #ffebee; border-radius: 10px; margin-bottom: 25px;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; color: var(--vermelho); margin-bottom: 15px;"></i>
                    <h3 style="color: #d32f2f; margin-bottom: 10px;">Atenção!</h3>
                    <p style="color: #5f2120; line-height: 1.6;">Esta ação é <strong>irreversível</strong>. Todos os seus dados serão permanentemente excluídos.</p>
                </div>
                
                <form id="deleteProfileForm" action="excluir_conta.php" method="POST">
                    <div class="form-group">
                        <label for="confirmPassword">Digite sua senha para confirmar:</label>
                        <input type="password" id="confirmPassword" name="senha" required placeholder="Digite sua senha atual">
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="closeDeleteModal()">Cancelar</button>
                        <button type="submit" class="btn-delete">Excluir Minha Conta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação de Logout - AGORA EM ROXO 🎨 -->
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--roxo-suave), var(--roxo-claro));">
                <h2><i class="fas fa-sign-out-alt"></i> Sair da Conta</h2>
                <span class="close-modal" onclick="closeLogoutModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="logout-confirmation">
                    <i class="fas fa-question-circle" style="color: var(--roxo-claro);"></i>
                    <h3 style="color: var(--roxo-principal);">Tem certeza que deseja sair?</h3>
                    <p>Você será desconectado da sua conta e redirecionado para a página de login.</p>
                    <p style="color: var(--roxo-principal); font-weight: 500;">
                        <i class="fas fa-info-circle"></i> Para acessar novamente, será necessário entrar com seu e-mail e senha.
                    </p>
                    
                    <div class="logout-actions">
                        <button type="button" class="btn-cancel-logout" onclick="closeLogoutModal()">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <a href="logout.php" class="btn-confirm-logout">
                            <i class="fas fa-sign-out-alt"></i> Sim, sair da conta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Funções para os modais
        function openPhotoModal() {
            document.getElementById('photoModal').style.display = 'flex';
        }

        function closePhotoModal() {
            document.getElementById('photoModal').style.display = 'none';
            document.getElementById('photoInput').value = '';
        }

        function openEditModal() {
            document.getElementById('editProfileModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editProfileModal').style.display = 'none';
        }

        function openDeleteModal() {
            document.getElementById('deleteProfileModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            document.getElementById('deleteProfileModal').style.display = 'none';
        }

        function openLogoutModal() {
            document.getElementById('logoutModal').style.display = 'flex';
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').style.display = 'none';
        }

        // Preview da imagem
        function previewImage(input) {
            const preview = document.getElementById('previewImg');
            const defaultIcon = document.getElementById('defaultIcon');
            const file = input.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (defaultIcon) defaultIcon.style.display = 'none';
                    
                    // Validação
                    if (file.size > 5 * 1024 * 1024) {
                        alert('A imagem é muito grande! Máximo 5MB.');
                        input.value = '';
                        preview.style.display = 'none';
                        if (defaultIcon) defaultIcon.style.display = 'block';
                    }
                    
                    if (!file.type.match('image/jpeg') && !file.type.match('image/png')) {
                        alert('Formato inválido! Use JPG ou PNG.');
                        input.value = '';
                        preview.style.display = 'none';
                        if (defaultIcon) defaultIcon.style.display = 'block';
                    }
                }
                
                reader.readAsDataURL(file);
            }
        }

        // Máscaras para formulário
        document.addEventListener('DOMContentLoaded', function() {
            // Máscara para CPF no modal
            const cpfInput = document.getElementById('editCpf');
            if (cpfInput) {
                cpfInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length <= 11) {
                        value = value.replace(/(\d{3})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    }
                    e.target.value = value;
                });
            }

            // Máscara para CEP no modal
            const cepInput = document.getElementById('editCep');
            if (cepInput) {
                cepInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length <= 8) {
                        value = value.replace(/(\d{5})(\d)/, '$1-$2');
                    }
                    e.target.value = value;
                });
            }
        });

        // Fechar modais ao clicar fora
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal');
            modals.forEach(modal => {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            });
        }

        // Auto-remover alertas após 5 segundos
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>