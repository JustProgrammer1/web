<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Soma de Números</title>
</head>
<body>
    <h1>Soma de números</h1>

    <form method="post">
        <label>Números separados por vírgula:
            <input type="text" name="numeros" placeholder="10,20,30" required>
        </label>
        <button type="submit">Calcular soma</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $texto = $_POST['numeros'];
        $lista = explode(',', $texto);
        $soma = 0;

        foreach ($lista as $item) {
            $soma += (int) trim($item);
        }

        echo "<p>Soma: <strong>$soma</strong></p>";
    }
    ?>
</body>
</html>
