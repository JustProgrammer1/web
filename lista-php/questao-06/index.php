<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Par ou Ímpar</title>
</head>
<body>
    <h1>Verificar Par ou Ímpar</h1>

    <form method="post">
        <label>Número: <input type="number" name="numero" required></label>
        <button type="submit">Verificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $numero = (int) $_POST['numero'];
        $resultado = ($numero % 2 === 0) ? 'Par' : 'Ímpar';

        echo "<p>Número: <strong>$numero</strong></p>";
        echo "<p>Resultado: <strong>$resultado</strong></p>";
    }
    ?>
</body>
</html>
