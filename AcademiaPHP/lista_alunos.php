<?php
include("conexao.php");

try {
    $sql = "SELECT * FROM alunos ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $alunos = [];
    $erro = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lista de Alunos</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">POWER <span>GYM</span></div>
</header>

<div class="container tabela-container">
    <div class="box box-lista">
        <h2>Alunos Cadastrados</h2>

        <?php if (!empty($erro)): ?>
            <div class="mensagem"><h3>Erro</h3><p><?= htmlspecialchars($erro) ?></p></div>
        <?php endif; ?>

        <?php if (empty($alunos)): ?>
            <p>Nenhum aluno cadastrado ainda.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Objetivo</th>
                </tr>

                <?php foreach ($alunos as $aluno): ?>
                <tr>
                    <td><?= htmlspecialchars($aluno['id']) ?></td>
                    <td><?= htmlspecialchars($aluno['nome']) ?></td>
                    <td><?= htmlspecialchars($aluno['idade']) ?></td>
                    <td><?= htmlspecialchars($aluno['objetivo']) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a href="home.php" class="botao">Voltar</a>
    </div>
</div>

</body>
</html>
