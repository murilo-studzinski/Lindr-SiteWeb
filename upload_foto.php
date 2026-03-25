<?php
session_start();
require 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Método inválido!";
    header("Location: perfil.php");
    exit();
}

try {
    // Verificar se foi enviado um arquivo
    if (!isset($_FILES['foto_perfil']) || $_FILES['foto_perfil']['error'] === UPLOAD_ERR_NO_FILE) {
        throw new Exception("Nenhuma imagem foi selecionada!");
    }
    
    $file = $_FILES['foto_perfil'];
    
    // Validações
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Erro no upload do arquivo!");
    }
    
    if ($file['size'] > $max_size) {
        throw new Exception("A imagem deve ter no máximo 5MB!");
    }
    
    $file_info = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($file_info, $file['tmp_name']);
    finfo_close($file_info);
    
    if (!in_array($mime_type, $allowed_types)) {
        throw new Exception("Formato de imagem inválido! Use JPG ou PNG.");
    }
    
    // Diretório de upload
    $upload_dir = 'uploads/fotos_perfil/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Gerar nome único para o arquivo
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = 'foto_' . $_SESSION['usuario_id'] . '_' . time() . '.' . $file_extension;
    $destination = $upload_dir . $new_filename;
    
    // Mover arquivo
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Deletar foto antiga se existir
        $stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
        $stmt->execute([$_SESSION['usuario_id']]);
        $old_photo = $stmt->fetchColumn();
        
        if ($old_photo && file_exists($old_photo)) {
            unlink($old_photo);
        }
        
        // Atualizar banco de dados
        $stmt = $conn->prepare("UPDATE usuarios SET foto_perfil = ? WHERE id = ?");
        $stmt->execute([$destination, $_SESSION['usuario_id']]);
        
        // Atualizar sessão
        $_SESSION['usuario_foto'] = $destination;
        
        $_SESSION['success_message'] = "Foto de perfil atualizada com sucesso!";
    } else {
        throw new Exception("Erro ao salvar a imagem!");
    }
    
} catch (Exception $e) {
    $_SESSION['error_message'] = $e->getMessage();
}

header("Location: perfil.php");
exit();
?>