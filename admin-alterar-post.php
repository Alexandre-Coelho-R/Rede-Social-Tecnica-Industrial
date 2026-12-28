<?php

require_once 'backend/funcoes.php';

$conn = conectar_bd();

$id = $_GET["id"];

if (!is_numeric($id)) exit("Esse não é um id válido");

$sql = "SELECT titulo, descricao, midia FROM post WHERE id = :id";

$variavel = $conn->prepare($sql);
$variavel->execute([":id" => $id]);

$post = $variavel->fetch(PDO::FETCH_ASSOC);

if (!$post) exit("Esse post não existe");
?>

<?php $css="admin.css"; require_once '_cabecalho.php'; ?>

<body>
    <h1>Rede Social Técnica Industrial</h1>

    <form action="backend/editar-post.php" method="post" enctype="multipart/form-data" id="form-alterar-post">
        <label for="nome">Título:</label>
        <input type="text" id="titulo" name="titulo" value="<?=htmlspecialchars($post["titulo"])?>" maxlength="50" required>

        <label for="midia">Mídia do post</label>
        <input type="file" name="midia" id="midia" accept=".jpg, .jpeg, .png, .gif, .webp, .avif, .svg">

        <label for="nome">Descrição:</label>
        <input type="text" id="descricao" name="descricao" value="<?=htmlspecialchars($post["descricao"])?>" maxlength="200" required>

        <input type="hidden" id="id" name="id" value="<?=$id?>">

        <input type="hidden" id="caminho_original" name="caminho_original" value="<?=htmlspecialchars($post["midia"])?>">

        <button type="submit">Editar</button>
    </form>

    <a href="admin.php" id="a_voltar">Voltar à página de admin</a>
</body>
</html>