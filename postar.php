<?php $css="postar.css"; require_once '_cabecalho.php'; ?>
<body>
    <h1>Rede Social Técnica Industrial</h1>

    
    <form action="backend/criar-post.php" method="POST" enctype="multipart/form-data">
        <h2>Faça seu post</h2>
        <label for="titulo">Título do post</label>
        <input type="text" name="titulo" id="titulo" maxlength="50" required>

        <label for="descricao">Descrição do post</label>
        <textarea type="text" name="descricao" id="descricao" maxlength="200" required></textarea>

        <label for="midia">Mídia do post</label>
        <input type="file" name="midia" id="midia" accept=".jpg, .jpeg, .png, .gif, .webp, .avif, .svg">

        <input type="submit">
    </form>

    <a href="index.php" id="a_voltar">Voltar à página principal</a>
</body>
</html>