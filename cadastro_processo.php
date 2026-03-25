<?php
session_start();
// INÍCIO: Adicionado para garantir que o redirecionamento funcione corretamente
ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Certifique-se de que 'config.php' inicia a conexão PDO na variável $conn
require 'config.php'; 

// ------------------------------------------------------------------
// 1. VALIDAÇÃO DO MÉTODO DE ENVIO
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['cadastro_erro'] = "Método de envio inválido!";
    header("Location: cadastro.php");
    ob_end_flush(); // Limpa e envia o buffer
    exit;
}

// ------------------------------------------------------------------
// 2. VERIFICAÇÃO DE CAMPOS OBRIGATÓRIOS E ATRIBUIÇÃO
// ------------------------------------------------------------------
$campos_obrigatorios = ['nome', 'email', 'senha', 'cpf', 'data_nascimento', 'cep', 'cidade', 'estado'];
foreach ($campos_obrigatorios as $campo) {
    // Usando isset() e verificando se não está vazio
    if (!isset($_POST[$campo]) || empty(trim($_POST[$campo]))) {
        $_SESSION['cadastro_erro'] = "Preencha todos os campos obrigatórios!";
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }
}

// Limpeza e atribuição das variáveis
$nome = trim($_POST['nome']);
$email = trim(strtolower($_POST['email'])); // Sempre bom guardar e-mails em minúsculo
$senha = $_POST['senha'];
$cpf = trim($_POST['cpf']);
$data_nascimento = $_POST['data_nascimento'];
$cep = trim($_POST['cep']);
$cidade = trim($_POST['cidade']);
$estado = trim($_POST['estado']);

// Variável para armazenar o caminho da foto, se houver upload
$foto_perfil = null;

// ------------------------------------------------------------------
// 3. MANUSEIO DO UPLOAD DE FOTO
// ------------------------------------------------------------------
$upload_dir = 'uploads/fotos_perfil/';

// Função para limpar o upload em caso de erro
function apagar_foto($caminho) {
    if ($caminho && file_exists($caminho)) {
        unlink($caminho);
    }
}

// Certifique-se de que o diretório existe
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
         $_SESSION['cadastro_erro'] = "Erro de servidor: Não foi possível criar o diretório de uploads.";
         header("Location: cadastro.php");
         ob_end_flush();
         exit;
    }
}

if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto_perfil'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];

    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png']; 
    
    // Validação da Extensão
    if (!in_array($file_ext, $allowed)) {
        $_SESSION['cadastro_erro'] = "Tipo de arquivo inválido para foto de perfil. Use JPG ou PNG.";
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }
    
    // Validação do Tamanho (5MB)
    if ($file_size > 5000000) { 
        $_SESSION['cadastro_erro'] = "A foto de perfil é muito grande (máximo 5MB).";
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }

    // Criar nome único para o arquivo
    $file_new_name = uniqid('foto_', true) . '.' . $file_ext;
    $file_destination = $upload_dir . $file_new_name;
    
    // Mover o arquivo
    if (move_uploaded_file($file_tmp, $file_destination)) {
        $foto_perfil = $file_destination; // Salva o caminho no banco
    } else {
        $_SESSION['cadastro_erro'] = "Erro ao fazer upload da foto!";
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }
} else if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_NO_FILE) {
    // Tratar outros erros de upload
    $upload_errors = array(
        1 => 'O arquivo excede o limite de tamanho definido no PHP',
        2 => 'O arquivo excede o limite de tamanho definido no formulário',
        3 => 'O upload do arquivo foi feito parcialmente',
        // 4 é tratado no `UPLOAD_ERR_NO_FILE`
        6 => 'Pasta temporária não existe',
        7 => 'Falha ao escrever o arquivo no disco',
        8 => 'Uma extensão do PHP interrompeu o upload'
    );
    
    $error_code = $_FILES['foto_perfil']['error'];
    $error_message = isset($upload_errors[$error_code]) ? $upload_errors[$error_code] : 'Erro desconhecido';
    
    $_SESSION['cadastro_erro'] = "Erro de upload de foto: " . $error_message;
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}
// ------------------------------------------------------------------
// 4. VALIDAÇÕES DE DADOS ADICIONAIS
// ------------------------------------------------------------------

// Validação de E-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['cadastro_erro'] = "E-mail inválido!";
    apagar_foto($foto_perfil);
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}

// Validação de Senha
if (strlen($senha) < 6) {
    $_SESSION['cadastro_erro'] = "A senha deve ter no mínimo 6 caracteres!";
    apagar_foto($foto_perfil);
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}

// Validação de CPF (formato básico)
// Melhoria: remove caracteres não numéricos antes da validação.
$cpf_numerico = preg_replace('/[^0-9]/', '', $cpf);
if (strlen($cpf_numerico) != 11) {
    $_SESSION['cadastro_erro'] = "CPF inválido! O CPF deve conter 11 dígitos.";
    apagar_foto($foto_perfil);
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}
// OBS: Uma validação completa de CPF exige uma função mais complexa.

// Validação de Idade (Mínimo 18 anos)
$data_nascimento_obj = new DateTime($data_nascimento);
$hoje = new DateTime('today');
$idade = $data_nascimento_obj->diff($hoje)->y;

if ($idade < 18) {
    $_SESSION['cadastro_erro'] = "Você deve ter pelo menos 18 anos!";
    apagar_foto($foto_perfil);
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}

// ------------------------------------------------------------------
// 5. PROCESSAMENTO DO BANCO DE DADOS
// ------------------------------------------------------------------
try {
    // 5.1. VERIFICAR SE O E-MAIL OU CPF JÁ EXISTEM
    $sqlCheck = "SELECT id FROM usuarios WHERE email = ? OR cpf = ?";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->execute([$email, $cpf]);

    if ($stmtCheck->rowCount() > 0) {
        $_SESSION['cadastro_erro'] = "Este e-mail ou CPF já está cadastrado!";
        apagar_foto($foto_perfil);
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }

    // 5.2. HASH DA SENHA (ESSENCIAL PARA SEGURANÇA)
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // 5.3. INSERIR NO BANCO
    $sql = "INSERT INTO usuarios (nome, email, senha, cpf, data_nascimento, cep, cidade, estado, foto_perfil, tipo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'usuario')";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute([$nome, $email, $senha_hash, $cpf, $data_nascimento, $cep, $cidade, $estado, $foto_perfil])) {
        
        // Cadastro bem-sucedido - INICIA A SESSÃO DO USUÁRIO
        $novo_usuario_id = $conn->lastInsertId();
        
        $_SESSION['usuario_id'] = $novo_usuario_id;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_nivel'] = 'usuario';
        $_SESSION['usuario_foto'] = $foto_perfil;
        
        header("Location: panel_usuario.php");
        ob_end_flush();
        exit;

    } else {
        // Se falhou a inserção
        apagar_foto($foto_perfil);
        $_SESSION['cadastro_erro'] = "Erro ao cadastrar no banco de dados!";
        header("Location: cadastro.php");
        ob_end_flush();
        exit;
    }

} catch (PDOException $e) {
    // Se falhou no banco
    apagar_foto($foto_perfil);
    // Em produção, registre o erro completo, mas mostre uma mensagem genérica ao usuário
    $_SESSION['cadastro_erro'] = "Erro no banco de dados. Tente novamente mais tarde.";
    // Opcional: para debug, você pode usar: $_SESSION['cadastro_erro'] = "Erro no banco de dados: " . $e->getMessage();
    header("Location: cadastro.php");
    ob_end_flush();
    exit;
}
?>