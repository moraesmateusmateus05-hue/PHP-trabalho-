<?php
include("conexao.php");
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $idade = (int)($_POST['idade'] ?? 0);
    $objetivo = trim($_POST['objetivo'] ?? '');

    if ($nome === '' || $idade <= 0 || $objetivo === '') {
        $mensagem = "<div class='mensagem'><h3>Erro</h3><p>Preencha todos os campos corretamente.</p></div>";
    } else {
        try {
            $sql = "INSERT INTO alunos (nome, idade, objetivo) VALUES (:nome, :idade, :objetivo)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':idade' => $idade,
                ':objetivo' => $objetivo
            ]);

            $mensagem = "<div class='mensagem sucesso'><h3>Aluno cadastrado!</h3><p>Os dados foram salvos com sucesso.</p></div>";
        } catch (PDOException $e) {
            $mensagem = "<div class='mensagem'><h3>Erro ao cadastrar</h3><p>" . htmlspecialchars($e->getMessage()) . "</p></div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos - Power Gym</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">POWER <span>GYM</span></div>
</header>

<div class="container">
    <div class="box">
        <h2>Novo Aluno</h2>

        <?= $mensagem ?>

        <form action="cadastro.php" method="POST">
            <label>Nome do Aluno</label>
            <input type="text" name="nome" placeholder="Ex: João Silva" required>

            <label>Idade</label>
            <input type="number" name="idade" placeholder="Ex: 25" required min="1">

            <label>Objetivo</label>
            <select name="objetivo" required>
                <option value="">Selecione um objetivo...</option>
                <option value="Hipertrofia">Hipertrofia</option>
                <option value="Emagrecimento">Emagrecimento</option>
                <option value="Condicionamento Físico">Condicionamento Físico</option>
                <option value="Saúde e Qualidade de Vida">Saúde e Qualidade de Vida</option>
            </select>

            <button type="submit">Salvar Cadastro</button>
        </form>

        <a href="home.php" class="voltar">Voltar para Home</a>
    </div>
</div>

</body>
</html>
