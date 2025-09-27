<?php
defined('CONTROL') or die('Acesso negado!');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicação</title>
</head>
<body>

    <?php require 'nav.php' ?>
    <h3>Bem vindo a aplicação!</h3>
    <hr>
    <span>Usuário: <strong><?= $_SESSION['usuario'] ?> </strong> </span>
    <span>
        <a href="?rota=logout">Sair</a>
    </span>   
    <hr>
    [conteúdo]
</body>
</html>