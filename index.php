<?php
require_once 'backend/funcoes.php';

$conn = conectar_bd();
?>

<?php $css="index.css"; $js="index.js"; require_once '_cabecalho.php'; ?>
<body>
    <h1>Rede Social Técnica Industrial</h1>

    
    <div id="posts">
        <?php
        $select = $conn -> query("SELECT * FROM post ORDER BY id DESC");

        while ($linha = $select->fetch() ) {
            $id = $linha["id"];
            $titulo = $linha["titulo"];
            $midia = "midia/" . $linha["midia"];
            $descricao = $linha["descricao"];
            $curtidas = $linha["curtidas"];

            $classeLike = (isset($_COOKIE["curtido_" . $id])) ? "like ativo" : "like";
            
            echo "
            <section class='post'>
                <div class='parte-principal'>
                    <h2>" . htmlspecialchars($titulo) . "</h2>
                    <img src='" . htmlspecialchars($midia) . "' alt='Mídia do post' class='midia'>
                    <p>" . htmlspecialchars($descricao) . "</p>
                    <form method='POST' class='reacao' id='form-$id'>
                        <input type='hidden' value='$id' name='id'>
                        <textarea rows='1' placeholder='Escreva seu comentário' class='comentario' name='comentario' maxlength='100'></textarea>
                        <div class='box-do-like'>
                            <button class='$classeLike' type='submit' formaction='backend/curtir-post.php'><i class='fa-solid fa-heart'></i></button>
                            <span>$curtidas</span>
                        </div>
                        <button class='enviar oculto' type='submit' formaction='backend/comentar-post.php'><i class='fa-solid fa-paper-plane'></i></button>
                    </form>
                </div>
            ";

            $select2 = $conn -> query("SELECT texto FROM comentario WHERE fk_post=$id ORDER BY id_comentario ASC");
            $textos_comentarios = $select2 -> fetchAll(PDO::FETCH_COLUMN);

            if (count($textos_comentarios) >= 0) {
                echo "
                <div class='comentarios'>
                    <h2>Comentários</h2>
                    <div class='textos'>
                ";

                foreach ($textos_comentarios as $texto_comentario) {
                    echo "<p>" . htmlspecialchars($texto_comentario) . "</p>";
                }

                echo "
                    </div>
                    <button class='botao'>Mostrar comentários</button>
                </div>
                ";
            }
            
            echo "</section>";
        }
        ?>
    </div>

    <a href="postar.php" id="link_postar">+</a>
</body>
</html>