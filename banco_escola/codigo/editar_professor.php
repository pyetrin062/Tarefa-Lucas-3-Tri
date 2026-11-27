<?php
require_once "conexao.php";

if (!isset($_GET['id'])) {
    die("Professor não encontrado!");
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM professor WHERE idprofessor = ?";
$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$professor = mysqli_fetch_assoc($resultado);

if (!$professor) {
    die("Professor não encontrado!");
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
    <h1>Editar professor</h1>

<form action="atualizar_professor.php" method="POST" enctype="multipart/form-data">

    <?php

    echo "<input type=\"hidden\" name=\"id\" value=\"" . $professor['idprofessor'] . "\">";

    echo "Nome:<br>";
    echo "<input type=\"text\" name=\"nome\" value=\"" . htmlspecialchars($professor['nome']) . "\" required>";

    echo "<br><br>";

    echo "Disciplina:<br>";
    echo "<input type=\"text\" name=\"disciplina\" value=\"" . htmlspecialchars($professor['disciplina']) . "\" required>";
    echo "<br><br>";

    echo "Telefone:<br>";
    echo "<input type=\"text\" name=\"telefone\" value=\"" . htmlspecialchars($professor['telefone']) . "\" required>";
    echo "<br><br>";

    echo "Senha (deixe em branco para manter a atual):<br>";
    echo "<input type=\"password\" name=\"senha\">";
    echo "<br><br>";

    echo "Foto atual:<br>";
    echo "<img src=\"fotos/" . htmlspecialchars($professor['foto']) . "\" width=\"100\">";
    echo "<br><br>";

    echo "Alterar foto:<br>";
    echo "<input type=\"file\" name=\"foto\" accept=\"image/*\">";
    echo "<br><br>";

    ?>

    <button type="submit">Salvar alterações</button>

</form>

<br>

<a href="lista_professores.php">Voltar para lista</a>
</body>
</html>
