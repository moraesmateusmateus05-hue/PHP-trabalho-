<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Power Gym</title>

<style>
*{ margin:0; padding:0; box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; }
body{ background:#111; color:white; }
header{ background:#1c1c1c; padding:20px; border-bottom:3px solid #ff0000; }
.logo{ text-align:center; font-size:32px; font-weight:bold; }
.logo span{ color:#ff0000; }
.container{ display:flex; justify-content:center; align-items:center; height:80vh; }
.card{ background:#1c1c1c; width:500px; padding:40px; border-radius:15px; text-align:center; box-shadow:0 0 20px rgba(255,0,0,.4); }
.card h1{ color:#ff0000; margin-bottom:20px; }
.card p{ font-size:18px; margin-bottom:30px; }
.botao{ text-decoration:none; background:#ff0000; color:white; padding:12px 25px; border-radius:8px; font-weight:bold; }
.botao:hover{ background:#cc0000; }
</style>

</head>
<body>

<header>
    <div style="display: flex; justify-content: center; gap: 15px;">
    <a href="cadastro.php" class="botao" style="background: #444;">
        Cadastrar Aluno
    </a>

    <a href="lista_alunos.php" class="botao">
        Lista de Alunos
    </a>

    <a href="index.php" class="botao">
        Sair
    </a>
</div>
    <div class="logo">
        POWER <span>GYM</span>
    </div>
</header>

<div class="container">
    <div class="card">
        <h1>Bem-vindo à Power Gym!</h1>
        <p>Seu login foi realizado com sucesso.</p>

        <div style="display: flex; justify-content: center; gap: 15px;">
            <a href="cadastro.php" class="botao" style="background: #444;">
                Cadastrar Aluno
            </a>
            <a href="index.php" class="botao">
                Sair
            </a>
        </div>
    </div>
</div>

</body>
</html>