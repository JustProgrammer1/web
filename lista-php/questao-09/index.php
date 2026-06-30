<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Análise de String</title>
</head>
<body>
    <h1>Análise de texto</h1>

    <form method="post">
        <label>Texto: <input type="text" name="texto" required></label>
        <button type="submit">Analisar</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $texto = $_POST['texto'];
        $tamanho = strlen($texto);

        $textoMinusculo = strtolower($texto);
        $textoInvertido = strrev($textoMinusculo);
        $palindromo = ($textoMinusculo === $textoInvertido) ? 'Sim' : 'Não';

        $vogais = preg_match_all('/[aeiouáéíóúâêîôûãõ]/i', $texto);
        $consoantes = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/i', $texto);

        echo "<p>Tamanho: <strong>$tamanho</strong></p>";
        echo "<p>Palíndromo: <strong>$palindromo</strong></p>";
        echo "<p>Vogais: <strong>$vogais</strong></p>";
        echo "<p>Consoantes: <strong>$consoantes</strong></p>";
    }
    ?>
</body>
</html>
