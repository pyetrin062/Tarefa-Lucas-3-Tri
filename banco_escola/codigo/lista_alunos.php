<?php
require_once "conexao.php";

$sql = "SELECT * FROM aluno ORDER BY idaluno DESC";
$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Alunos cadastrados</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Idade</th>
        <th>Endereço</th>
        <th>Foto</th>
    </tr>

 <?php while ($aluno = mysqli_fetch_assoc($resultado)) {

    echo "<tr>";
        echo "<td>" . $aluno['idaluno'] . "</td>";

        
        echo "<td>" . htmlspecialchars($aluno['nome']) . "</td>";

        echo "<td>" . htmlspecialchars($aluno['idade']) . "</td>";

        echo "<td>" . htmlspecialchars($aluno['endereco']) . "</td>";

        echo "<td>" . htmlspecialchars($aluno['foto']) . "</td>";
        
        echo "<td>";
            echo "<a href='editar_aluno.php?id=" . $aluno['idaluno'] . "'>Editar</a>";        
            echo "</td>";
            echo "<td>";
            echo "<img src=\"fotos/" . htmlspecialchars($aluno['foto']) . "\" width=\"150\" height=\"120\">";            
            echo "</td>";
    echo "</tr>";

        }
    ?>

    <a href="home.php">Voltar</a>

</table>

</body>
</html>