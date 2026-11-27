<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <h2>Cadastro aluno</h2>
    <form action="salvar_aluno.php" method="post" enctype="multipart/form-data">
        Nome: <br>
        <input type="text" name="nome"> <br><br>
        idade: <br>
        <input type="text" name="idade"> <br><br>
        endereco: <br>
        <input type="text" name="endereco"> <br><br>
        senha: <br>
        <input type="text" name="senha"> <br><br>
        Foto: <br>
        <input type="file" name="foto"> <br><br>

        <input type="submit" value="Cadastrar">
    </form>

    <a href="index.php">Voltar</a>
</body>
</body>
</html>