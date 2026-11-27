<?php
include("conexao.php");

$nome_turma = $_POST['nome_turma'];
$aluno = $_POST['idaluno'];
$professor = $_POST['idprofessor'];

$sql = "INSERT INTO turma
(nome_turma, aluno_idaluno, professor_idprofessor)
VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "sii", $nome_turma, $aluno, $professor);
mysqli_stmt_execute($stmt);

header("Location: index.php");
?>