<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Intervalo de Números</title>
    <style>
        .numero {
            display: inline-block;
            margin: 5px;
            padding: 8px 12px;
            background: #3498db;
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Intervalo de números</h1>

    <form method="post">
        <label>Início: <input type="number" name="inicio" required></label><br><br>
        <label>Fim: <input type="number" name="fim" required></label><br><br>
        <button type="submit">Mostrar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $inicio = (int) $_POST['inicio'];
        $fim = (int) $_POST['fim'];

        if ($inicio <= $fim) {
            echo "<div>";

            for ($i = $inicio; $i <= $fim; $i++) {
                echo "<span class=\"numero\">$i</span>";
            }

            echo "</div>";
        } else {
            echo "<p>O início deve ser menor ou igual ao fim.</p>";
        }
    }
    ?>
</body>
</html>
