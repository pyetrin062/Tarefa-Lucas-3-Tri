<?php
require_once "conexao.php";

$sql = "SELECT * FROM professor ORDER BY idprofessor DESC";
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
    <h1>Professores cadastrados</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Foto</th>
        <th>Nome</th>
        <th>Disciplina</th>
        <th>Telefone</th>
        <th>Ação</th>
    </tr>

    <?php while ($professor = mysqli_fetch_assoc($resultado)) {

    echo "<tr>";
        echo "<td>" . $professor['idprofessor'] . "</td>";

        echo "<td>";
            echo "<img src='fotos/" . htmlspecialchars($professor['foto']) . "'>";
        echo "</td>";

        echo "<td>" . htmlspecialchars($professor['nome']) . "</td>";
        echo "<td>" . htmlspecialchars($professor['disciplina']) . "</td>";

        echo "<td>" . htmlspecialchars($professor['telefone']) . "</td>";

        echo "<td>";
            echo "<a href='editar_professor.php?id=" . $professor['idprofessor'] . "'>";
                echo "Editar";
            echo "</a>";
        echo "</td>";
    echo "</tr>";

        }
    ?>
    <a href="home.php">Voltar</a>


</table>

</body>
</html>
