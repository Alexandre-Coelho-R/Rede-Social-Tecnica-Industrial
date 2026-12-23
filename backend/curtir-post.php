<?php
require_once '../includes/funcoes.php';

if (!isset($_POST["id"])) voltarPagina("../index.php");

$conn = conectar_bd();

$id = $_POST["id"];

// Se tiver curtido antes
if (isset($_COOKIE["curtido_$id"])) {
    $sql = "UPDATE post
            SET curtidas = curtidas - 1
            WHERE id=:id";  

    try {
        $variavel = $conn -> prepare($sql);
        $variavel -> execute([":id" => $id]);
    } catch (PDOException $e) {
        exit("Erro no banco de dados");
    }

    setcookie("curtido_$id", true, time() - 67, "/");
} else { // Se não tiver curtido antes
    $sql = "UPDATE post
            SET curtidas = curtidas + 1
            WHERE id=:id";
    
    try {
        $variavel = $conn -> prepare($sql);
        $variavel -> execute([":id" => $id]);
    } catch (PDOException $e) {
        exit("Erro no banco de dados");
    }

    setcookie("curtido_$id", true, time() + 300 * 24 * 60 * 60, "/");
}

voltarPagina("../index.php#form-$id");
?>