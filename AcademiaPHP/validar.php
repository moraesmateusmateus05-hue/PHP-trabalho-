<?php
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$usuario = trim($_POST['usuario'] ?? '');
$senha = trim($_POST['senha'] ?? '');
$erro = false;

try {
    $sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND senha = :senha";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':usuario' => $usuario,
        ':senha' => $senha
    ]);

    if ($stmt->rowCount() > 0) {
        header("Location: home.php");
        exit();
    }

    $erro = true;
} catch (PDOException $e) {
    $erro = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Erro de Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">
<div class="box">
    <h2>ACESSO NEGADO</h2>
    <p>Usuário ou senha incorretos.</p>
    <a href="index.php" class="botao">Voltar ao Login</a>
</div>
</body>
</html>
