<?php
session_start();

// Verificar se o usuário é admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_nivel'] != 'admin') {
    header("Location: login.php");
    exit;
}

require 'config.php';

// Buscar todos os usuários
$sql = "SELECT id, nome, email, cpf, data_nascimento, cep, cidade, estado, tipo, data_criacao FROM usuarios ORDER BY data_criacao DESC";
$stmt = $conn->query($sql);
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindr - Painel Administrativo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: #333;
            line-height: 1.6;
        }

        /* Estilos para mensagens de alerta */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 1200px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 1200px;
            border: 1px solid #f5c6cb;
            text-align: center;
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
            color: #6921a8;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-welcome {
            font-weight: 600;
            color: #6921a8;
        }

        .nav-link {
            color: #6921a8;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-link:hover {
            background: #6921a8;
            color: white;
        }

        /* Container principal */
        .admin-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .admin-header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .admin-header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .admin-header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        /* Estatísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
        }

        .stat-info h3 {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #6921a8;
        }

        /* Barra de ações */
        .action-bar {
            margin-bottom: 30px;
            text-align: right;
        }

        .btn-add-user {
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-add-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(105, 33, 168, 0.4);
        }

        /* Tabela */
        .users-table-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .users-table-container h2 {
            margin-bottom: 20px;
            color: #6921a8;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table th,
        .users-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .users-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #6921a8;
        }

        .users-table tr:hover {
            background: #f8f9fa;
        }

        .user-badge {
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .badge-admin {
            background: #ffeaa7;
            color: #856404;
        }

        .badge-user {
            background: #d1ecf1;
            color: #0c5460;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit, .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #17a2b8;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
        }

        .btn-edit:hover, .btn-delete:hover {
            transform: translateY(-2px);
        }

        .current-user {
            color: #666;
            font-style: italic;
        }

        .no-users {
            text-align: center;
            color: #666;
            padding: 40px;
        }

        /* Modais */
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
            max-width: 600px;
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

        .close-modal, .close-edit-modal, .close-delete-modal {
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

        .btn-cancel, .btn-cancel-edit, .btn-cancel-delete {
            padding: 12px 24px;
            border: 2px solid #6921a8;
            background: white;
            color: #6921a8;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-save, .btn-save-edit, .btn-confirm-delete {
            padding: 12px 24px;
            border: none;
            background: linear-gradient(135deg, #6921a8, #8b39d9);
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-cancel:hover, .btn-cancel-edit:hover, .btn-cancel-delete:hover {
            background: #f0e6ff;
        }

        .btn-save:hover, .btn-save-edit:hover, .btn-confirm-delete:hover {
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
    </style>
</head>
<body>

<!-- Mensagens de feedback -->
<?php  
if (isset($_SESSION['admin_sucesso'])) {
    echo "<div class='alert-success'>".$_SESSION['admin_sucesso']."</div>";
    unset($_SESSION['admin_sucesso']);
}

if (isset($_SESSION['admin_erro'])) {
    echo "<div class='alert-error'>".$_SESSION['admin_erro']."</div>";
    unset($_SESSION['admin_erro']);
}
?>

<header class="navbar">
    <div class="logo">🏳️‍🌈 Lindr Admin</div>

    <nav class="nav-links">
        <span class="admin-welcome">Olá, <?php echo $_SESSION['usuario_nome']; ?>! 👑</span>
      
        <a href="logout.php" class="nav-link">Sair</a>
    </nav>
</header>

<main class="admin-container">
    <div class="admin-header">
        <h1>Painel Administrativo</h1>
        <p>Gerencie usuários e administradores do sistema</p>
    </div>

    <!-- Estatísticas -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <h3>Total de Usuários</h3>
                <span class="stat-number">
                    <?php 
                    $sqlTotal = "SELECT COUNT(*) as total FROM usuarios";
                    $resultTotal = $conn->query($sqlTotal);
                    $total = $resultTotal->fetch(PDO::FETCH_ASSOC);
                    echo $total['total'];
                    ?>
                </span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <h3>Administradores</h3>
                <span class="stat-number">
                    <?php 
                    $sqlAdmin = "SELECT COUNT(*) as admins FROM usuarios WHERE tipo = 'admin'";
                    $resultAdmin = $conn->query($sqlAdmin);
                    $admins = $resultAdmin->fetch(PDO::FETCH_ASSOC);
                    echo $admins['admins'];
                    ?>
                </span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div class="stat-info">
                <h3>Usuários Comuns</h3>
                <span class="stat-number">
                    <?php 
                    $sqlUser = "SELECT COUNT(*) as users FROM usuarios WHERE tipo = 'usuario'";
                    $resultUser = $conn->query($sqlUser);
                    $users = $resultUser->fetch(PDO::FETCH_ASSOC);
                    echo $users['users'];
                    ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Botão para adicionar novo usuário -->
    <div class="action-bar">
        <button class="btn-add-user" id="addUserBtn">
            <i class="fas fa-plus"></i>
            Adicionar Novo Usuário
        </button>
    </div>

    <!-- Tabela de usuários -->
    <div class="users-table-container">
        <h2>Lista de Usuários</h2>
        
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>CPF</th>
                    <th>Tipo</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($usuarios) > 0): ?>
                    <?php foreach($usuarios as $usuario): ?>
                    <tr>
                        <td>#<?php echo $usuario['id']; ?></td>
                        <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['cpf']); ?></td>
                        <td>
                            <span class="user-badge <?php echo $usuario['tipo'] == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo $usuario['tipo'] == 'admin' ? '👑 Admin' : '👤 Usuário'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($usuario['data_criacao'])); ?></td>
                        <td class="actions">
                            <button class="btn-edit" onclick="openEditModal(
                                <?php echo $usuario['id']; ?>, 
                                '<?php echo htmlspecialchars($usuario['nome']); ?>', 
                                '<?php echo htmlspecialchars($usuario['email']); ?>',
                                '<?php echo htmlspecialchars($usuario['cpf']); ?>',
                                '<?php echo $usuario['data_nascimento']; ?>',
                                '<?php echo htmlspecialchars($usuario['cep']); ?>',
                                '<?php echo htmlspecialchars($usuario['cidade']); ?>',
                                '<?php echo htmlspecialchars($usuario['estado']); ?>',
                                '<?php echo $usuario['tipo']; ?>'
                            )">
                                <i class="fas fa-edit"></i>
                            </button>
                            <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                            <button class="btn-delete" onclick="openDeleteModal(<?php echo $usuario['id']; ?>, '<?php echo htmlspecialchars($usuario['nome']); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                            <?php else: ?>
                            <span class="current-user">Você</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="no-users">Nenhum usuário cadastrado</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Modal Adicionar Usuário -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Adicionar Novo Usuário</h2>
            <span class="close-modal">&times;</span>
        </div>
        <div class="modal-body">
            <form id="addUserForm" action="admin_adicionar_usuario.php" method="POST">
                <div class="form-group">
                    <label for="addNome">Nome completo</label>
                    <input type="text" id="addNome" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="addEmail">E-mail</label>
                    <input type="email" id="addEmail" name="email" required>
                </div>

                <div class="form-group">
                    <label for="addCpf">CPF</label>
                    <input type="text" id="addCpf" name="cpf" placeholder="000.000.000-00" required>
                </div>

                <div class="form-group">
                    <label for="addDataNascimento">Data de Nascimento</label>
                    <input type="date" id="addDataNascimento" name="data_nascimento" required>
                </div>

                <div class="form-group">
                    <label for="addCep">CEP</label>
                    <input type="text" id="addCep" name="cep" placeholder="00000-000" required>
                </div>

                <div class="form-group">
                    <label for="addCidade">Cidade</label>
                    <input type="text" id="addCidade" name="cidade" required>
                </div>

                <div class="form-group">
                    <label for="addEstado">Estado</label>
                    <select id="addEstado" name="estado" required>
                        <option value="">Selecione</option>
                        <option value="AC">Acre</option>
                        <option value="AL">Alagoas</option>
                        <option value="AP">Amapá</option>
                        <option value="AM">Amazonas</option>
                        <option value="BA">Bahia</option>
                        <option value="CE">Ceará</option>
                        <option value="DF">Distrito Federal</option>
                        <option value="ES">Espírito Santo</option>
                        <option value="GO">Goiás</option>
                        <option value="MA">Maranhão</option>
                        <option value="MT">Mato Grosso</option>
                        <option value="MS">Mato Grosso do Sul</option>
                        <option value="MG">Minas Gerais</option>
                        <option value="PA">Pará</option>
                        <option value="PB">Paraíba</option>
                        <option value="PR">Paraná</option>
                        <option value="PE">Pernambuco</option>
                        <option value="PI">Piauí</option>
                        <option value="RJ">Rio de Janeiro</option>
                        <option value="RN">Rio Grande do Norte</option>
                        <option value="RS">Rio Grande do Sul</option>
                        <option value="RO">Rondônia</option>
                        <option value="RR">Roraima</option>
                        <option value="SC">Santa Catarina</option>
                        <option value="SP">São Paulo</option>
                        <option value="SE">Sergipe</option>
                        <option value="TO">Tocantins</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="addSenha">Senha</label>
                    <input type="password" id="addSenha" name="senha" required>
                    <small class="password-note">Mínimo 6 caracteres</small>
                </div>
                
                <div class="form-group">
                    <label for="addNivel">Tipo de usuário</label>
                    <select id="addNivel" name="nivel" required>
                        <option value="usuario">👤 Usuário</option>
                        <option value="admin">👑 Administrador</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel">Cancelar</button>
                    <button type="submit" class="btn-save">Adicionar Usuário</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Usuário -->
<div id="editUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Editar Usuário</h2>
            <span class="close-edit-modal">&times;</span>
        </div>
        <div class="modal-body">
            <form id="editUserForm" action="admin_editar_usuario.php" method="POST">
                <input type="hidden" id="editUserId" name="id">
                
                <div class="form-group">
                    <label for="editUserName">Nome completo</label>
                    <input type="text" id="editUserName" name="nome" required>
                </div>
                
                <div class="form-group">
                    <label for="editUserEmail">E-mail</label>
                    <input type="email" id="editUserEmail" name="email" required>
                </div>

                <div class="form-group">
                    <label for="editUserCpf">CPF</label>
                    <input type="text" id="editUserCpf" name="cpf" required>
                </div>

                <div class="form-group">
                    <label for="editUserDataNascimento">Data de Nascimento</label>
                    <input type="date" id="editUserDataNascimento" name="data_nascimento" required>
                </div>

                <div class="form-group">
                    <label for="editUserCep">CEP</label>
                    <input type="text" id="editUserCep" name="cep" required>
                </div>

                <div class="form-group">
                    <label for="editUserCidade">Cidade</label>
                    <input type="text" id="editUserCidade" name="cidade" required>
                </div>

                <div class="form-group">
                    <label for="editUserEstado">Estado</label>
                    <select id="editUserEstado" name="estado" required>
                        <option value="">Selecione</option>
                        <option value="AC">Acre</option>
                        <option value="AL">Alagoas</option>
                        <option value="AP">Amapá</option>
                        <option value="AM">Amazonas</option>
                        <option value="BA">Bahia</option>
                        <option value="CE">Ceará</option>
                        <option value="DF">Distrito Federal</option>
                        <option value="ES">Espírito Santo</option>
                        <option value="GO">Goiás</option>
                        <option value="MA">Maranhão</option>
                        <option value="MT">Mato Grosso</option>
                        <option value="MS">Mato Grosso do Sul</option>
                        <option value="MG">Minas Gerais</option>
                        <option value="PA">Pará</option>
                        <option value="PB">Paraíba</option>
                        <option value="PR">Paraná</option>
                        <option value="PE">Pernambuco</option>
                        <option value="PI">Piauí</option>
                        <option value="RJ">Rio de Janeiro</option>
                        <option value="RN">Rio Grande do Norte</option>
                        <option value="RS">Rio Grande do Sul</option>
                        <option value="RO">Rondônia</option>
                        <option value="RR">Roraima</option>
                        <option value="SC">Santa Catarina</option>
                        <option value="SP">São Paulo</option>
                        <option value="SE">Sergipe</option>
                        <option value="TO">Tocantins</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="editUserSenha">Nova senha</label>
                    <input type="password" id="editUserSenha" name="senha" placeholder="Deixe em branco para manter a atual">
                    <small class="password-note">Mínimo 6 caracteres</small>
                </div>
                
                <div class="form-group">
                    <label for="editUserNivel">Tipo de usuário</label>
                    <select id="editUserNivel" name="nivel" required>
                        <option value="usuario">👤 Usuário</option>
                        <option value="admin">👑 Administrador</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel-edit">Cancelar</button>
                    <button type="submit" class="btn-save-edit">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Excluir Usuário -->
<div id="deleteUserModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Excluir Usuário</h2>
            <span class="close-delete-modal">&times;</span>
        </div>
        <div class="modal-body">
            <div class="delete-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Atenção!</h3>
                <p>Você está prestes a excluir o usuário: <strong id="deleteUserName"></strong></p>
                <p>Esta ação <strong>não pode ser desfeita</strong>.</p>
            </div>
            
            <form id="deleteUserForm" action="admin_excluir_usuario.php" method="POST">
                <input type="hidden" id="deleteUserId" name="id">
                
                <div class="form-actions">
                    <button type="button" class="btn-cancel-delete">Cancelar</button>
                    <button type="submit" class="btn-confirm-delete">Excluir Usuário</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// JavaScript para controlar os modais
document.addEventListener('DOMContentLoaded', function() {
    // Elementos dos modais
    const addModal = document.getElementById('addUserModal');
    const editModal = document.getElementById('editUserModal');
    const deleteModal = document.getElementById('deleteUserModal');
    
    // Botões de abrir
    const addBtn = document.getElementById('addUserBtn');
    
    // Botões de fechar
    const closeAddBtn = document.querySelector('.close-modal');
    const closeEditBtn = document.querySelector('.close-edit-modal');
    const closeDeleteBtn = document.querySelector('.close-delete-modal');
    
    const cancelAddBtn = document.querySelector('.btn-cancel');
    const cancelEditBtn = document.querySelector('.btn-cancel-edit');
    const cancelDeleteBtn = document.querySelector('.btn-cancel-delete');

    // Formulários
    const addUserForm = document.getElementById('addUserForm');
    const editUserForm = document.getElementById('editUserForm');

    // Abrir modal de adicionar
    addBtn.addEventListener('click', function() {
        addModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    });

    // Fechar modais
    function closeAddModal() { addModal.style.display = 'none'; document.body.style.overflow = 'auto'; }
    function closeEditModal() { editModal.style.display = 'none'; document.body.style.overflow = 'auto'; }
    function closeDeleteModal() { deleteModal.style.display = 'none'; document.body.style.overflow = 'auto'; }

    closeAddBtn.addEventListener('click', closeAddModal);
    closeEditBtn.addEventListener('click', closeEditModal);
    closeDeleteBtn.addEventListener('click', closeDeleteModal);
    cancelAddBtn.addEventListener('click', closeAddModal);
    cancelEditBtn.addEventListener('click', closeEditModal);
    cancelDeleteBtn.addEventListener('click', closeDeleteModal);

    // Fechar modais clicando fora
    [addModal, editModal, deleteModal].forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                if (modal === addModal) closeAddModal();
                if (modal === editModal) closeEditModal();
                if (modal === deleteModal) closeDeleteModal();
            }
        });
    });

    // Fechar com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddModal();
            closeEditModal();
            closeDeleteModal();
        }
    });

    // Máscaras para CPF e CEP
    function aplicarMascaras() {
        // Máscara para CPF no modal de adicionar
        const addCpfInput = document.getElementById('addCpf');
        if (addCpfInput) {
            addCpfInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length <= 11) {
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                }
                e.target.value = value;
            });
        }

        // Máscara para CEP no modal de adicionar
        const addCepInput = document.getElementById('addCep');
        if (addCepInput) {
            addCepInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length <= 8) {
                    value = value.replace(/(\d{5})(\d)/, '$1-$2');
                }
                e.target.value = value;
            });
        }

        // Máscara para CPF no modal de editar
        const editCpfInput = document.getElementById('editUserCpf');
        if (editCpfInput) {
            editCpfInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length <= 11) {
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d)/, '$1.$2');
                    value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                }
                e.target.value = value;
            });
        }

        // Máscara para CEP no modal de editar
        const editCepInput = document.getElementById('editUserCep');
        if (editCepInput) {
            editCepInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length <= 8) {
                    value = value.replace(/(\d{5})(\d)/, '$1-$2');
                }
                e.target.value = value;
            });
        }
    }

    aplicarMascaras();

    // Validação do formulário de adicionar usuário
    addUserForm.addEventListener('submit', function(e) {
        const cpfInput = document.getElementById('addCpf');
        const dataInput = document.getElementById('addDataNascimento');
        const senhaInput = document.getElementById('addSenha');
        
        if (!cpfInput.value.match(/^\d{3}\.\d{3}\.\d{3}-\d{2}$/)) {
            e.preventDefault();
            alert('Por favor, digite um CPF válido no formato: 000.000.000-00');
            cpfInput.focus();
            return;
        }

        if (!dataInput.value) {
            e.preventDefault();
            alert('Por favor, selecione a data de nascimento');
            dataInput.focus();
            return;
        }

        if (senhaInput.value.length < 6) {
            e.preventDefault();
            alert('A senha deve ter no mínimo 6 caracteres');
            senhaInput.focus();
            return;
        }

        // Validar idade
        const dataNascimento = new Date(dataInput.value);
        const hoje = new Date();
        let idade = hoje.getFullYear() - dataNascimento.getFullYear();
        const mes = hoje.getMonth() - dataNascimento.getMonth();
        
        if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
            idade--;
        }

        if (idade < 18) {
            e.preventDefault();
            alert('O usuário deve ter pelo menos 18 anos');
            dataInput.focus();
            return;
        }
    });

    // Validação do formulário de editar usuário
    editUserForm.addEventListener('submit', function(e) {
        const cpfInput = document.getElementById('editUserCpf');
        const dataInput = document.getElementById('editUserDataNascimento');
        const senhaInput = document.getElementById('editUserSenha');
        
        if (!cpfInput.value.match(/^\d{3}\.\d{3}\.\d{3}-\d{2}$/)) {
            e.preventDefault();
            alert('Por favor, digite um CPF válido no formato: 000.000.000-00');
            cpfInput.focus();
            return;
        }

        if (!dataInput.value) {
            e.preventDefault();
            alert('Por favor, selecione a data de nascimento');
            dataInput.focus();
            return;
        }

        // Validar idade
        const dataNascimento = new Date(dataInput.value);
        const hoje = new Date();
        let idade = hoje.getFullYear() - dataNascimento.getFullYear();
        const mes = hoje.getMonth() - dataNascimento.getMonth();
        
        if (mes < 0 || (mes === 0 && hoje.getDate() < dataNascimento.getDate())) {
            idade--;
        }

        if (idade < 18) {
            e.preventDefault();
            alert('O usuário deve ter pelo menos 18 anos');
            dataInput.focus();
            return;
        }

        // Validar senha apenas se foi preenchida
        if (senhaInput.value && senhaInput.value.length < 6) {
            e.preventDefault();
            alert('A senha deve ter no mínimo 6 caracteres');
            senhaInput.focus();
            return;
        }
    });
});

// Funções globais para abrir modais
function openEditModal(id, nome, email, cpf, dataNascimento, cep, cidade, estado, tipo) {
    document.getElementById('editUserId').value = id;
    document.getElementById('editUserName').value = nome;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserCpf').value = cpf;
    document.getElementById('editUserDataNascimento').value = dataNascimento;
    document.getElementById('editUserCep').value = cep;
    document.getElementById('editUserCidade').value = cidade;
    document.getElementById('editUserEstado').value = estado;
    document.getElementById('editUserNivel').value = tipo;
    document.getElementById('editUserSenha').value = '';
    
    document.getElementById('editUserModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function openDeleteModal(id, nome) {
    document.getElementById('deleteUserId').value = id;
    document.getElementById('deleteUserName').textContent = nome;
    
    document.getElementById('deleteUserModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
</script>