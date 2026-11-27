<?php
require_once "conexao.php";

if (!isset($_GET['id'])) {
    die("Aluno não encontrado!");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM aluno WHERE idaluno = ?";
$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$aluno = mysqli_fetch_assoc($resultado);

if (!$aluno) {
    die("Aluno não encontrado!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar aluno</h1>

<form action="atualizar_aluno.php" method="POST" enctype="multipart/form-data">

    <?php

    echo "<input type=\"hidden\" name=\"id\" value=\"" . $aluno['idaluno'] . "\">";

    echo "Nome:<br>";
    echo "<input type=\"text\" name=\"nome\" value=\"" . htmlspecialchars($aluno['nome']) . "\" required>"; 

    echo "<br><br>";

    echo "Idade:<br>";
    echo "<input type=\"number\" name=\"idade\" value=\"" . $aluno['idade'] . "\" required>";
    echo "<br><br>";

    echo "Endereço:<br>";
    echo "<input type=\"text\" name=\"endereco\" value=\"" . htmlspecialchars($aluno['endereco']) . "\" required>";
    echo "<br><br>";

    echo "Senha (deixe em branco para manter a atual):<br>";
    echo "<input type=\"password\" name=\"senha\">";
    echo "<br><br>";

    echo "Foto atual:<br>";
    echo "<img src=\"fotos/" . htmlspecialchars($aluno['foto']) . "\" width=\"100\">";
    echo "<br><br>";

    echo "Alterar foto:<br>";
    echo "<input type=\"file\" name=\"foto\" accept=\"image/*\">";
    echo "<br><br>";

    ?>

    <button type="submit">Salvar alterações</button>

</form>

<br>

<a href="lista_alunos.php">Voltar para lista</a>
</body>
</html>