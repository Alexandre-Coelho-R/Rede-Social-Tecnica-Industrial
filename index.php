<?php
require_once './includes/funcoes.php';

$conn = conectar_bd();
?>

<?php $css="index.css"; require_once './includes/cabecalho.php'; ?>
<body>
    <h1>Rede Social Técnica Industrial</h1>

    <div id="posts">
    <?php
    $select = $conn -> query("SELECT * FROM post");

    while ($linha = $select->fetch() ) {
        $titulo = $linha["titulo"];
        $midia = "./imagens/" . $linha["midia"];
        $descricao = $linha["descricao"];
        
        echo "
        <section class='post'>
            <h2>$titulo</h2>
            <img src='$midia' alt='Mídia do post'>
            <h3>$descricao</h3>
        </section>
        ";
    }
    ?>
    </div>
</body>
</html>