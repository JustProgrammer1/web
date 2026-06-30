<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Usuários cadastrados</h1>

    <?php
    require 'config.php';

    $conexao = conectar();
    $resultado = $conexao->query('SELECT id, nome, email, telefone FROM usuarios');

    if ($resultado->num_rows === 0) {
        echo '<p>A tabela está vazia.</p>';
    } else {
        echo '<table>';
        echo '<tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th></tr>';

        while ($linha = $resultado->fetch_assoc()) {
            echo '<tr>';
            echo '<td>' . $linha['id'] . '</td>';
            echo '<td>' . htmlspecialchars($linha['nome']) . '</td>';
            echo '<td>' . htmlspecialchars($linha['email']) . '</td>';
            echo '<td>' . htmlspecialchars($linha['telefone']) . '</td>';
            echo '</tr>';
        }

        echo '</table>';
    }

    $conexao->close();
    ?>
</body>
</html>
