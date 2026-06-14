<?php
// Arquivo de conexão com o banco de dados
$host = "localhost";
$banco = "power_gym";
$usuario = "root";
$senha = "";

try {
    // Primeiro conecta no MySQL sem selecionar banco, para conseguir criar o banco caso ele não exista
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cria o banco de dados, se ainda não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$banco` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$banco`");

    // Cria a tabela de usuários para o login
    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(50) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL
    )");

    // Cria a tabela de alunos cadastrados
    $pdo->exec("CREATE TABLE IF NOT EXISTS alunos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        idade INT NOT NULL,
        objetivo VARCHAR(100) NOT NULL
    )");

    // Cria um usuário padrão para conseguir entrar no sistema
    $sql = "INSERT IGNORE INTO usuarios (usuario, senha) VALUES (:usuario, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario' => 'admin',
        ':senha' => '123'
    ]);

} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}
?>
