<?php
session_start();

$usuarioCorreto = 'admin';
$senhaCorreta = '1234';

if (isset($_GET['sair'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($usuario === $usuarioCorreto && $senha === $senhaCorreta) {
        $_SESSION['logado'] = true;
        header('Location: principal.php');
        exit;
    }

    $erro = 'Usuário ou senha incorretos.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if (!empty($erro)) : ?>
        <p style="color: red;"><?= $erro ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Usuário: <input type="text" name="usuario" required></label><br><br>
        <label>Senha: <input type="password" name="senha" required></label><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>
