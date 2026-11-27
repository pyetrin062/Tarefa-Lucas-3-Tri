<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$idade = $_POST['idade'];
$endereco= $_POST['endereco'];
$senha = $_POST['senha'];
$foto = $_FILES['foto'];


$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "fotos/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO aluno (nome, idade, endereco, senha_aluno, foto) 
VALUES ('?', '?', '?', '?', '?')";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $nome, $idade, $endereco, $senha_nova, $novo_nome );
mysqli_stmt_execute($stmt);

header("Location: index.php");
?>