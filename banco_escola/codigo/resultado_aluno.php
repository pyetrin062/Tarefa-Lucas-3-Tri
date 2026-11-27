<?php
require_once "conexao.php";

$nome = $_GET['nome'];

$sql = "SELECT * FROM aluno WHERE nome LIKE ? ORDER BY nome ASC";

$stmt = mysqli_prepare($conexao, $sql);

$pesquisa = "%" . $nome . "%";

mysqli_stmt_bind_param($stmt, "s", $pesquisa);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado da pesquisa</title>
</head>
<body>

    <h1>Resultado da pesquisa</h1>

    <h3>Aluno pesquisado: <?php echo htmlspecialchars($nome); ?></h3>

    <?php

    if (mysqli_num_rows($resultado) > 0) {

        while ($aluno = mysqli_fetch_assoc($resultado)) {

            echo "<p>";
            echo "Nome: " . htmlspecialchars($aluno['nome']);
            echo "</p>";

        }

    } else {

        echo "<p>Nenhum aluno encontrado!</p>";

    }

    ?>

    <br>

    <a href="pesquisa_aluno.php">Nova pesquisa</a>

    <br><br>

    <a href="home.php">Voltar</a>

</body>
</html>
