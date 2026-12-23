<?php
require_once './includes/funcoes.php';

$conn = conectar_bd();
?>

<?php $css="index.css"; $js="index.js"; require_once './includes/cabecalho.php'; ?>


<body>
    <header>
        <img src="cti.png">
        <h1>Rede Social Técnica Industrial</h1>
    </header>

    <div id="posts">
        <?php
        $select = $conn -> query("SELECT * FROM post");

        while ($linha = $select->fetch() ) {
            $id = $linha["id"];
            $titulo = $linha["titulo"];
            // $midia = "./imagens/" . $linha["midia"];
            $midia = "condicoesespeciais.webp";
            $descricao = $linha["descricao"];
            $curtidas = $linha["curtidas"];

            $classeLike = (isset($_COOKIE["curtido_" . $id])) ? "like ativo" : "like";

            echo "
            <section class='post'>
                <h2>$titulo</h2>
                <img src='$midia' alt='Mídia do post'>
                <p>$descricao</p>
                <form method='POST' class='reacao' id='form-$id'>
                    <input type='hidden' value='$id' name='id'>
                    <textarea rows='1' placeholder='Escreva seu comentário' class='comentario' name='comentario' maxlength='100'></textarea>
                    <div class='box-do-like'>
                        <button class='$classeLike' type='submit' formaction='backend/curtir-post.php'><i class='fa-solid fa-heart'></i></button>
                        <span>$curtidas</span>
                    </div>
                    <button class='enviar oculto' type='submit' formaction='backend/comentar-post.php'><i class='fa-solid fa-paper-plane'></i></button>
                </form>
            </section>
            ";

        }
        ?>
    </div>
</body>
