<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>IMC - Resultado</title>
</head>
<body>
    <h1>Resultado do IMC</h1>

    <?php
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $peso = (float) ($_POST['peso'] ?? 0);
    $altura = (float) ($_POST['altura'] ?? 0);

    $imc = $peso / ($altura * $altura);
    $imcFormatado = number_format($imc, 2, ',', '.');
    ?>

    <p>Nome: <strong><?= htmlspecialchars($nome) ?></strong></p>
    <p>E-mail: <strong><?= htmlspecialchars($email) ?></strong></p>
    <p>Peso: <strong><?= $peso ?> kg</strong></p>
    <p>Altura: <strong><?= $altura ?> m</strong></p>
    <p>IMC: <strong><?= $imcFormatado ?></strong></p>

    <p><a href="pagina1.php">Calcular novamente</a></p>
</body>
</html>
