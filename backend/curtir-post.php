<?php
session_start();

require_once '../includes/funcoes.php';

if (!isset($_POST["id"])) voltarPagina("../index.php");

$conn = conectar_bd();

$id = $_POST["id"];

// Se tiver curtido antes
if ($_SESSION["curtidos"][$id] ?? false) {
    $sql = "UPDATE post
            SET curtidas = curtidas - 1
            WHERE id=:id";  

    unset($_SESSION["curtidos"][$id]);

} else { // Se não tiver curtido antes
    $sql = "UPDATE post
            SET curtidas = curtidas + 1
            WHERE id=:id";

    $_SESSION["curtidos"][$id] = true;
}

// Colocar no banco de dados

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":id" => $id]);
} catch (PDOException $e) {
    exit("Erro no banco de dados");
}


voltarPagina("../index.php#form-$id");
?>