<?php
require_once "conexao.php";

$id = (int) $_POST['id'];
$nome = $_POST['nome'];
$disciplina = $_POST['disciplina'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];

// Buscar foto e senha atuais
$sql = "SELECT foto, senha_professor FROM professor WHERE idprofessor = ?";
$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$professor = mysqli_fetch_assoc($resultado);

if (!$professor) {
    die("Professor não encontrado!");
}

$foto = $professor['foto'];
$senha_nova = $professor['senha_professor'];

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
$sql = "UPDATE professor SET nome = ?, disciplina = ?, telefone = ?,
senha_professor = ?, foto = ? WHERE idprofessor = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $nome,
    $disciplina,
    $telefone,
    $senha_nova,
    $foto,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: lista_professor.php");
    exit;
} else {
    echo "Erro ao atualizar professor: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
?>
