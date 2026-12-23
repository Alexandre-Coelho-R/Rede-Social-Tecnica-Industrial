<?php
require_once './includes/funcoes.php';

$conn = conectar_bd();
?>

<?php $css="index.css"; require_once './includes/cabecalho.php'; ?>
<body>
    <h1>Rede Social Técnica Industrial</h1>

    <div id="posts">
        <section class='post'>
            <h2>Explique por que 1/14 é dízima</h2>
            <img src='condicoesespeciais.webp' alt='Mídia do post'>
            <h3>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ratione saepe, repudiandae earum id dignissimos hic nobis dolore deleniti molestiae!</h3>
            <form method="POST" action="backend/comentar.php" class="reacao">
                <textarea rows="1" placeholder="Escreva seu comentário" class="comentario"></textarea>
                <button class="like" type="button"><i class="fa-solid fa-heart"></i></button>
                <button class="enviar oculto" type="submit"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </section>

        <section class='post'>
            <h2>Explique por que 1/14 é dízima</h2>
            <img src='condicoesespeciais.webp' alt='Mídia do post'>
            <h3>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Ratione saepe, repudiandae earum id dignissimos hic nobis dolore deleniti molestiae!</h3>
            <form method="POST" action="backend/comentar.php" class="reacao">
                <textarea rows="1" placeholder="Escreva seu comentário" class="comentario"></textarea>
                <button class="like" type="button"><i class="fa-solid fa-heart"></i></button>
                <button class="enviar oculto" type="submit"><i class="fa-solid fa-paper-plane"></i></button>
            </form>
        </section>    
    </div>
</body>
</html>