<?php
require_once "conexao.php";

$id = (int) $_POST['id'];
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$endereco = $_POST['endereco'];
$senha = $_POST['senha'];

// Buscar foto e senha atuais
$sql = "SELECT foto, senha_aluno FROM aluno WHERE idaluno = ?";
$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$aluno = mysqli_fetch_assoc($resultado);

if (!$aluno) {
    die("Aluno não encontrado!");
}

$foto = $aluno['foto'];
$senha_nova = $aluno['senha_aluno'];

// Verificar se uma nova senha foi informada
if (!empty($senha)) {
    $senha_nova = password_hash($senha, PASSWORD_DEFAULT);
}

// Verificar se uma nova foto foi enviada
if (isset($_FILES['foto']) &&
    $_FILES['foto']['error'] === UPLOAD_ERR_OK) {

    $nome_arquivo = $_FILES['foto']['name'];
    $caminho_temporario = $_FILES['foto']['tmp_name'];

    $extensao = strtolower(
        pathinfo($nome_arquivo, PATHINFO_EXTENSION)
    );

    $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($extensao, $extensoes_permitidas)) {
        die("Formato de imagem não permitido!");
    }

    $novo_nome = uniqid() . "." . $extensao;
    $caminho_destino = "fotos/" . $novo_nome;

    if (!move_uploaded_file($caminho_temporario, $caminho_destino)) {
        die("Erro ao enviar a nova foto!");
    }

    // Apagar foto antiga
    if (!empty($foto) && file_exists("fotos/" . $foto)) {
        unlink("fotos/" . $foto);
    }

    $foto = $novo_nome;
}

// Atualizar informações
$sql = "UPDATE aluno SET nome = ?, idade = ?, endereco = ?, senha_aluno = ?,
 foto = ? WHERE idaluno = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "sisssi", $nome, $idade, $endereco, $senha_nova, $foto, $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: lista_alunos.php");
    exit;
} else {
    echo "Erro ao atualizar aluno: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
