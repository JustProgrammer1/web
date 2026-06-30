<?php
session_start();

if (empty($_SESSION['logado'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Área principal</title>
</head>
<body>
    <h1>Bem-vindo!</h1>
    <p>Você está logado.</p>
    <p><a href="index.php?sair=1">Sair</a></p>
</body>
</html>
