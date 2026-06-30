<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sorteio de Número</title>
</head>
<body>
    <h1>Sorteio de número aleatório</h1>

    <form method="post">
        <label>Mínimo: <input type="number" name="min" required></label><br><br>
        <label>Máximo: <input type="number" name="max" required></label><br><br>
        <button type="submit">Sortear</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $min = (int) $_POST['min'];
        $max = (int) $_POST['max'];

        if ($min <= $max) {
            $sorteado = rand($min, $max);
            echo "<p>Número sorteado: <strong>$sorteado</strong></p>";
        } else {
            echo "<p>O mínimo deve ser menor ou igual ao máximo.</p>";
        }
    }
    ?>
</body>
</html>
