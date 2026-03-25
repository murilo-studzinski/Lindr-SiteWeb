<?php
session_start();
require 'config.php';

echo "<h2>Verificando Tabelas</h2>";

// Verificar tabela likes
try {
    $result = $conn->query("SHOW TABLES LIKE 'likes'");
    if ($result->rowCount() > 0) {
        echo "✅ Tabela 'likes' existe<br>";
        
        // Verificar estrutura
        $structure = $conn->query("DESCRIBE likes");
        echo "Estrutura da tabela likes:<br>";
        foreach ($structure->fetchAll(PDO::FETCH_ASSOC) as $col) {
            echo "- {$col['Field']} ({$col['Type']})<br>";
        }
    } else {
        echo "❌ Tabela 'likes' NÃO existe<br>";
    }
} catch (Exception $e) {
    echo "Erro ao verificar likes: " . $e->getMessage() . "<br>";
}

// Verificar tabela matches
try {
    $result = $conn->query("SHOW TABLES LIKE 'matches'");
    if ($result->rowCount() > 0) {
        echo "✅ Tabela 'matches' existe<br>";
        
        // Verificar estrutura
        $structure = $conn->query("DESCRIBE matches");
        echo "Estrutura da tabela matches:<br>";
        foreach ($structure->fetchAll(PDO::FETCH_ASSOC) as $col) {
            echo "- {$col['Field']} ({$col['Type']})<br>";
        }
        
        // Verificar se há matches
        $matches = $conn->query("SELECT * FROM matches");
        echo "Total de matches: " . $matches->rowCount() . "<br>";
        
    } else {
        echo "❌ Tabela 'matches' NÃO existe<br>";
    }
} catch (Exception $e) {
    echo "Erro ao verificar matches: " . $e->getMessage() . "<br>";
}

// Verificar usuários
try {
    $users = $conn->query("SELECT id, nome FROM usuarios LIMIT 5");
    echo "Usuários no sistema:<br>";
    foreach ($users->fetchAll(PDO::FETCH_ASSOC) as $user) {
        echo "- ID: {$user['id']}, Nome: {$user['nome']}<br>";
    }
} catch (Exception $e) {
    echo "Erro ao verificar usuários: " . $e->getMessage() . "<br>";
}
?>