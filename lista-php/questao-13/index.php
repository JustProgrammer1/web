<?php
$numeros = [10, 25, 3, 47, 8, 15];

$soma = array_sum($numeros);
$maior = max($numeros);
$menor = min($numeros);

echo "<h1>Operações com array</h1>";
echo "<p>Array: " . implode(', ', $numeros) . "</p>";
echo "<p>Soma: <strong>$soma</strong></p>";
echo "<p>Maior número: <strong>$maior</strong></p>";
echo "<p>Menor número: <strong>$menor</strong></p>";
