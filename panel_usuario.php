<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Buscar dados completos do usuário
require 'config.php';
$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT nome, email, cpf, data_nascimento, cep, cidade, estado, tipo, data_criacao FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario) {
    // Atualizar sessão com dados do banco
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_cpf'] = $usuario['cpf'];
    $_SESSION['usuario_data_nascimento'] = $usuario['data_nascimento'];
    $_SESSION['usuario_cep'] = $usuario['cep'];
    $_SESSION['usuario_cidade'] = $usuario['cidade'];
    $_SESSION['usuario_estado'] = $usuario['estado'];
    $_SESSION['usuario_nivel'] = $usuario['tipo'];
    $_SESSION['usuario_data_criacao'] = $usuario['data_criacao'];
} else {
    // Usuário não encontrado - fazer logout
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_principal.css">
    <title>Lindr - Encontros para Mulheres</title>
    <link rel="icon" href="bandeira.jpg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Estilos para mensagens de alerta */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 800px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 800px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }

        /* Estilos para modais */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.5em;
        }

        .close-modal, .close-delete-modal {
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: white;
        }

        .modal-body {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #6921a8;
        }

        .password-note {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 30px;
        }

        .btn-cancel, .btn-cancel-delete {
            padding: 12px 24px;
            border: 2px solid #6921a8;
            background: white;
            color: #6921a8;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-save, .btn-delete {
            padding: 12px 24px;
            border: none;
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-cancel:hover, .btn-cancel-delete:hover {
            background: #f0e6ff;
        }

        .btn-save:hover, .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(105, 33, 168, 0.4);
        }

        .delete-warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .delete-warning i {
            font-size: 2em;
            color: #f39c12;
            margin-bottom: 10px;
        }

        .delete-warning h3 {
            color: #856404;
            margin: 10px 0;
        }

        .delete-warning p {
            color: #856404;
            margin: 5px 0;
        }

        /* Estilos para a seção de perfil */
        .profile-section {
            background: white;
            margin: 40px auto;
            max-width: 800px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .profile-header h2 {
            margin: 0 0 20px 0;
            font-size: 2em;
        }

        .profile-avatar {
            font-size: 4em;
            color: rgba(255,255,255,0.9);
        }

        .profile-info {
            padding: 40px;
        }

        .info-group {
            display: grid;
            gap: 20px;
            margin-bottom: 40px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #6921a8;
        }

        .info-item i {
            color: #6921a8;
            font-size: 1.2em;
            margin-top: 2px;
        }

        .info-content {
            flex: 1;
        }

        .info-content label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .info-content span {
            color: #666;
        }

        .profile-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .edit-profile-btn, .delete-profile-btn, .logout-profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }

        .edit-profile-btn {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
        }

        .delete-profile-btn {
            background: #e74c3c;
            color: white;
        }

        .logout-profile-btn {
            background: #95a5a6;
            color: white;
        }

        .edit-profile-btn:hover, .delete-profile-btn:hover, .logout-profile-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<!-- Mensagens de feedback -->
<?php  
if (isset($_SESSION['editar_sucesso'])) {
    echo "<div class='alert-success'>".$_SESSION['editar_sucesso']."</div>";
    unset($_SESSION['editar_sucesso']);
}

if (isset($_SESSION['editar_erro'])) {
    echo "<div class='alert-error'>".$_SESSION['editar_erro']."</div>";
    unset($_SESSION['editar_erro']);
}

if (isset($_SESSION['excluir_erro'])) {
    echo "<div class='alert-error'>".$_SESSION['excluir_erro']."</div>";
    unset($_SESSION['excluir_erro']);
}
?>

<header class="navbar">
    <div class="logo">🏳️‍🌈 Lindr</div>

    <nav class="nav-links">
        <a href="explorar.php" class="nav-link">
            <i class="fas fa-search"></i>
            Explorar
        </a>
        <a href="matches.php" class="nav-link">
            <i class="fas fa-heart"></i>
            Matches
        </a>
       <a href="chat.php" class="nav-link">
    <i class="fas fa-comments"></i>
    Conversas
</a>
        <a href="perfil.php" class="nav-link">
            <i class="fas fa-user"></i>
            Meu Perfil
        </a>
        
    </nav>
</header>

<main class="hero">

    <!-- Cards informativos -->
    <div class="cards-info">
        <div class="card">🌈 Para mulheres</div>
        <div class="card">💜 Conexões reais</div>
        <div class="card">✨ 100% seguro</div>
    </div>

    <!-- Título e descrição -->
    <h1>Bem-vinda ao Lindr 💜</h1>
    <p>Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></strong>! O aplicativo de relacionamento feito para mulheres que buscam conexões autênticas, seguras e com propósito.</p>

    <!-- Botão de chamada à ação -->
    <a href="perfil.php">
        <button class="cta-btn">Ver Meu Perfil</button>
    </a>

    <!-- Tags no final da seção hero -->
    <div class="tags-bottom">
        <span>Feito com amor 💜</span>
        <span>Encontros autênticos</span>
        <span>Comunidade LGBTQIA+</span>
    </div>

</main>

<!-- Seção de recursos principais -->
<section class="features-section">
    <h2>Por que escolher o Lindr?</h2>
    
    <div class="features-grid">
        <div class="feature-item">
            <div class="icon"><i class="fas fa-lock"></i></div>
            <h3>Segurança em Primeiro Lugar</h3>
            <p>Verificação de perfil rigorosa e ferramentas avançadas de denúncia para garantir uma comunidade livre de toxicidade.</p>
        </div>

        <div class="feature-item">
            <div class="icon"><i class="fas fa-hand-holding-heart"></i></div>
            <h3>Conexões Profundas</h3>
            <p>Perguntas-chave e filtros baseados em valores ajudam você a encontrar pessoas que realmente combinam com sua essência.</p>
        </div>

        <div class="feature-item">
            <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
            <h3>Eventos e Comunidade</h3>
            <p>Descubra encontros e eventos exclusivos organizados pela comunidade Lindr na sua região.</p>
        </div>
    </div>
</section>



<!-- Chamada secundária à ação -->
<section class="cta-secondary">
    <h2>Pronta para se conectar?</h2>
    <p>Milhares de mulheres incríveis esperam por você.</p>
    <a href="explorar.php">
        <button class="cta-btn-secondary">Explorar Perfis</button>
    </a>
</section>

<!-- Rodapé -->
<footer>
    <p>© 2025 Lindr. Todos os direitos reservados.</p>
</footer>

<script>
// JavaScript para controlar os modais
document.addEventListener('DOMContentLoaded', function() {
    // Modais
    const editModal = document.getElementById('editProfileModal');
    const deleteModal = document.getElementById('deleteProfileModal');
    
    // Botões
    const editBtn = document.querySelector('.edit-profile-btn');
    const deleteBtn = document.querySelector('.delete-profile-btn');
    const closeEditBtn = document.querySelector('.close-modal');
    const closeDeleteBtn = document.querySelector('.close-delete-modal');
    const cancelEditBtn = document.querySelector('.btn-cancel');
    const cancelDeleteBtn = document.querySelector('.btn-cancel-delete');
    
    const editForm = document.getElementById('editProfileForm');
    const deleteForm = document.getElementById('deleteProfileForm');

    // Abrir modal de edição
    editBtn.addEventListener('click', function() {
        editModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });

    // Abrir modal de exclusão
    deleteBtn.addEventListener('click', function() {
        deleteModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });

    // Fechar modais
    function closeEditModal() {
        editModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function closeDeleteModal() {
        deleteModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    closeEditBtn.addEventListener('click', closeEditModal);
    closeDeleteBtn.addEventListener('click', closeDeleteModal);
    cancelEditBtn.addEventListener('click', closeEditModal);
    cancelDeleteBtn.addEventListener('click', closeDeleteModal);

    // Fechar modais clicando fora
    editModal.addEventListener('click', function(e) {
        if (e.target === editModal) {
            closeEditModal();
        }
    });

    deleteModal.addEventListener('click', function(e) {
        if (e.target === deleteModal) {
            closeDeleteModal();
        }
    });

    // Máscaras para CPF e CEP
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

    // Validação do formulário de edição
    editForm.addEventListener('submit', function(e) {
        const nomeInput = document.getElementById('editNome').value;
        const emailInput = document.getElementById('editEmail').value;
        const cpfInput = document.getElementById('editCpf').value;
        const dataInput = document.getElementById('editDataNascimento').value;
        const cepInput = document.getElementById('editCep').value;
        const cidadeInput = document.getElementById('editCidade').value;
        const estadoInput = document.getElementById('editEstado').value;
        const senhaInput = document.getElementById('editSenha').value;

        // Validações básicas
        if (nomeInput.trim() === '') {
            e.preventDefault();
            alert('Por favor, digite seu nome');
            return;
        }

        if (emailInput.trim() === '') {
            e.preventDefault();
            alert('Por favor, digite seu e-mail');
            return;
        }

        if (!cpfInput.match(/^\d{3}\.\d{3}\.\d{3}-\d{2}$/)) {
            e.preventDefault();
            alert('Por favor, digite um CPF válido no formato: 000.000.000-00');
            return;
        }

        if (!dataInput) {
            e.preventDefault();
            alert('Por favor, selecione sua data de nascimento');
            return;
        }

        if (cepInput.trim() === '') {
            e.preventDefault();
            alert('Por favor, digite seu CEP');
            return;
        }

        if (cidadeInput.trim() === '') {
            e.preventDefault();
            alert('Por favor, digite sua cidade');
            return;
        }

        if (estadoInput === '') {
            e.preventDefault();
            alert('Por favor, selecione seu estado');
            return;
        }

        if (senhaInput !== '' && senhaInput.length < 6) {
            e.preventDefault();
            alert('A senha deve ter no mínimo 6 caracteres');
            return;
        }

        // Validar idade
        const dataNascimento = new Date(dataInput);
        const hoje = new Date();
        const idade = hoje.getFullYear() - dataNascimento.getFullYear();
        const mes = hoje.getMonth() - dataNascimento.getMonth();
        
        if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
            idade--;
        }

        if (idade < 18) {
            e.preventDefault();
            alert('Você deve ter pelo menos 18 anos para usar o Lindr');
            return;
        }
    });

    // Validação do formulário de exclusão
    deleteForm.addEventListener('submit', function(e) {
        const senhaInput = document.getElementById('confirmPassword').value;

        if (senhaInput.trim() === '') {
            e.preventDefault();
            alert('Por favor, digite sua senha para confirmar a exclusão');
            return;
        }

        if (!confirm('Tem certeza que deseja excluir sua conta? Esta ação é irreversível!')) {
            e.preventDefault();
            return;
        }
    });

    // Fechar com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEditModal();
            closeDeleteModal();
        }
    });
});
</script>

</body>
</html>