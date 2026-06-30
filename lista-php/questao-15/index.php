<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>
</head>
<body>
    <h1>Cadastrar usuário</h1>

    <form method="post" action="inserir.php">
        <label>Nome: <input type="text" name="nome" required></label><br><br>
        <label>E-mail: <input type="email" name="email" required></label><br><br>
        <label>Telefone: <input type="text" name="telefone" required></label><br><br>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>
