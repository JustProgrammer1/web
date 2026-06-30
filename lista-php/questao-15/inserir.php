<?php
require 'config.php';

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$telefone = $_POST['telefone'] ?? '';

$conexao = conectar();

$stmt = $conexao->prepare('INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $nome, $email, $telefone);

if ($stmt->execute()) {
    echo '<p>Cadastro realizado com sucesso!</p>';
} else {
    echo '<p>Erro ao cadastrar: ' . $stmt->error . '</p>';
}

$stmt->close();
$conexao->close();

echo '<p><a href="index.php">Voltar</a></p>';
