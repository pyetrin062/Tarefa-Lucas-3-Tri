<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Cadastro Professor</h2>
    <form action="salvar_professor.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome"> <br><br>
        disciplina: <br>
        <input type="text" name="disciplina"> <br><br>
        telefone: <br>
        <input type="text" name="telefone"> <br><br>
        senha: <br>
        <input type="text" name="senha"> <br><br>
        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Cadastrar">
    </form>

    <a href="index.php">Voltar</a>
</body>
</html>