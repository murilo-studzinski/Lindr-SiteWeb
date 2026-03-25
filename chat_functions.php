<?php
require_once "config.php"; // deve criar $conn como PDO

/*
|--------------------------------------------------------------------------
| 1. BUSCAR OU CRIAR CONVERSA
|--------------------------------------------------------------------------
*/
function getOrCreateConversa($user1, $user2) {
    global $conn;

    if ($user1 == $user2) {
        return false;
    }

    $sql = "SELECT id FROM conversas
            WHERE 
                (user1_id = :u1a AND user2_id = :u2a)
             OR (user1_id = :u2b AND user2_id = :u1b)
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':u1a' => $user1,
        ':u2a' => $user2,
        ':u2b' => $user2,
        ':u1b' => $user1
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) return $row['id'];

    // Criar nova conversa
    $sql = "INSERT INTO conversas (user1_id, user2_id) VALUES (:u1, :u2)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':u1' => $user1,
        ':u2' => $user2
    ]);

    return $conn->lastInsertId();
}

/*
|--------------------------------------------------------------------------
| 2. LISTAR TODAS AS CONVERSAS DO USUÁRIO
|--------------------------------------------------------------------------
*/
function getConversasUsuario($usuario_id) {
    global $conn;

    $sql = "SELECT 
                c.id AS conversa_id,

                (SELECT COUNT(*) FROM mensagens 
                 WHERE conversa_id = c.id 
                 AND remetente_id != :uid1
                 AND lida = 0) AS nao_lidas,

                u.id AS outro_usuario_id,
                u.nome AS outro_usuario_nome,
                u.foto_perfil AS outro_usuario_foto,

                m.mensagem AS ultima_mensagem,
                m.data_envio AS ultima_mensagem_time

            FROM conversas c

            JOIN usuarios u
                ON (u.id = c.user1_id AND c.user2_id = :uid2)
                OR (u.id = c.user2_id AND c.user1_id = :uid3)

            LEFT JOIN mensagens m 
                ON m.id = (SELECT MAX(id) FROM mensagens WHERE conversa_id = c.id)

            ORDER BY ultima_mensagem_time DESC, c.id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':uid1' => $usuario_id,
        ':uid2' => $usuario_id,
        ':uid3' => $usuario_id
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/*
|--------------------------------------------------------------------------
| 3. BUSCAR MENSAGENS DA CONVERSA
|--------------------------------------------------------------------------
*/
function getMensagens($conversa_id) {
    global $conn;

    $sql = "SELECT m.*, u.nome, u.foto_perfil
            FROM mensagens m
            JOIN usuarios u ON u.id = m.remetente_id
            WHERE conversa_id = :cid
            ORDER BY data_envio ASC";

    $stmt = $conn->prepare($sql);
    $stmt->execute([':cid' => $conversa_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/*
|--------------------------------------------------------------------------
| 4. ENVIAR MENSAGEM
|--------------------------------------------------------------------------
*/
function enviarMensagem($conversa_id, $remetente_id, $texto) {
    global $conn;

    $sql = "INSERT INTO mensagens (conversa_id, remetente_id, mensagem, lida)
            VALUES (:c, :r, :m, 0)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':c' => $conversa_id,
        ':r' => $remetente_id,
        ':m' => $texto
    ]);
}

/*
|--------------------------------------------------------------------------
| 5. BUSCAR O OUTRO USUÁRIO
|--------------------------------------------------------------------------
*/
function getOutroUsuario($conversa_id, $usuario_id) {
    global $conn;

    $sql = "SELECT u.id, u.nome, u.foto_perfil
            FROM conversas c
            JOIN usuarios u 
              ON (u.id = c.user1_id AND u.id != :me1)
              OR (u.id = c.user2_id AND u.id != :me2)
            WHERE c.id = :cid
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":me1" => $usuario_id,
        ":me2" => $usuario_id,
        ":cid" => $conversa_id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/*
|--------------------------------------------------------------------------
| 6. MARCAR TODAS AS MENSAGENS COMO LIDAS
|--------------------------------------------------------------------------
*/
function marcarMensagensLidas($conversa_id, $usuario_id) {
    global $conn;

    $sql = "UPDATE mensagens 
            SET lida = 1
            WHERE conversa_id = :cid
            AND remetente_id != :uid";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':cid' => $conversa_id,
        ':uid' => $usuario_id
    ]);
}
