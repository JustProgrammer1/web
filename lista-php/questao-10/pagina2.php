<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>IMC - Página 2</title>
</head>
<body>
    <h1>Calcular IMC - Peso e altura</h1>

    <?php
    $nome = $_GET['nome'] ?? '';
    $email = $_GET['email'] ?? '';
    ?>

    <form action="pagina3.php" method="post">
        <input type="hidden" name="nome" value="<?= htmlspecialchars($nome) ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

        <label>Peso (kg): <input type="number" step="0.1" name="peso" required></label><br><br>
        <label>Altura (m): <input type="number" step="0.01" name="altura" required></label><br><br>
        <button type="submit">Calcular IMC</button>
    </form>
</body>
</html>
