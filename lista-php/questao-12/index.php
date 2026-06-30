<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Classificar Triângulo</title>
</head>
<body>
    <h1>Classificar triângulo</h1>

    <form method="post">
        <label>Lado A: <input type="number" step="0.1" name="a" required></label><br><br>
        <label>Lado B: <input type="number" step="0.1" name="b" required></label><br><br>
        <label>Lado C: <input type="number" step="0.1" name="c" required></label><br><br>
        <button type="submit">Classificar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $a = (float) $_POST['a'];
        $b = (float) $_POST['b'];
        $c = (float) $_POST['c'];

        $formaTriangulo = ($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a);

        if (!$formaTriangulo) {
            echo "<p>Esses lados <strong>não formam</strong> um triângulo.</p>";
        } elseif ($a === $b && $b === $c) {
            echo "<p>Triângulo <strong>Equilátero</strong> (todos os lados iguais).</p>";
        } elseif ($a === $b || $a === $c || $b === $c) {
            echo "<p>Triângulo <strong>Isósceles</strong> (dois lados iguais).</p>";
        } else {
            echo "<p>Triângulo <strong>Escaleno</strong> (todos os lados diferentes).</p>";
        }
    }
    ?>
</body>
</html>
