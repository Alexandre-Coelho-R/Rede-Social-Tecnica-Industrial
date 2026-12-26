<?php
require_once 'backend/funcoes.php';

$conn = conectar_bd();
?>

<?php $css="admin.css"; require_once '_cabecalho.php'; ?>
<body>
    <h1>Rede Social Técnica Industrial</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Mídia</th>
                <th>Descrição</th>
                <th>Edição</th>
                <th>Exclusão</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $select = $conn -> query("SELECT * FROM post");

            while ($linha = $select->fetch() ) {
                $id = $linha["id"];
                $titulo = $linha["titulo"];
                $midia = $linha["midia"];
                $descricao = $linha["descricao"];
                
                echo "
                    <tr>
                        <td>$id</td>
                        <td>" . htmlspecialchars($titulo) ."</td>
                        <td>" . htmlspecialchars($midia) ."</td>
                        <td>" . htmlspecialchars($descricao) ."</td>
                        <td><a href='admin-alterar-post.php?id=$id'><p>Editar</p></a></td>
                        <td> <form action='backend/excluir-post.php' method='post'> <input type='hidden' name='id' value='$id'> <input type='hidden' name='midia' value='$midia'> <button type='submit'>Excluir</button> </form> </td>
                    </tr>
                ";   
            }      
            ?>  
        </tbody>
    </table> 

    <a href="index.php" id="a_voltar">Voltar à página principal</a>
</body>
</html>