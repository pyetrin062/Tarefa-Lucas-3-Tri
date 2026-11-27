<?php
include("conexao.php");

// Buscar alunos
$sql_alunos = "SELECT idaluno, nome FROM aluno";
$resultado_alunos = mysqli_query($conexao, $sql_alunos);

// Buscar professores
$sql_professores = "SELECT idprofessor, nome FROM professor";
$resultado_professores = mysqli_query($conexao, $sql_professores);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>Cadastro turma</h2>

    <form action="salvar_turma.php" method="post" enctype="multipart/form-data">

        Nome turma: <br>
        <input type="text" name="nome_turma"> <br><br>
        aluno: <br>
        
        <select name="idaluno" required>
        <option value="">Selecione um aluno</option>
            <?php
            while ($aluno = mysqli_fetch_assoc($resultado_alunos)) {
            ?>
            <option value="<?php echo $aluno['idaluno']; ?>">
                <?php echo htmlspecialchars($aluno['nome']); ?>
            </option>
            <?php
            }
            ?>
        </select> <br> <br>

        professor: <br>
        <select name="idprofessor" required>
            <option value="">Selecione um professor</option>

            <?php
            while ($professor = mysqli_fetch_assoc($resultado_professores)) {
            ?>
                <option value="<?php echo $professor['idprofessor']; ?>">
                    <?php echo htmlspecialchars($professor['nome']); ?>
                </option>
            <?php
            }
            ?>
        </select>

        <input type="submit" value="enviar">

    </form>

    <a href="index.php">Voltar</a>
        


</body>
</html>