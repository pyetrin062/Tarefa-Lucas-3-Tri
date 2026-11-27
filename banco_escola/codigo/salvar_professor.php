<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$disciplina = $_POST['disciplina'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];
$foto = $_FILES['foto'];


$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "fotos/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO professor (nome, disciplina, telefone, senha_professor, foto) 
VALUES ('$nome', '$disciplina', '$telefone', '$senha_nova', '$novo_nome')";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nome, $disciplina, $telefone, $senha_nova, $novo_nome);
mysqli_stmt_execute($stmt);

header("Location: index.php");
