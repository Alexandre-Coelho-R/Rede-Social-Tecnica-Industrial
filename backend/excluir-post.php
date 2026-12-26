<?php

require_once 'funcoes.php';

$conn = conectar_bd();

$sql = "DELETE FROM post WHERE id=:id";

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":id" => $_POST["id"]]);
} catch (PDOException $e) {
    exit("Erro na conexão com o banco de dados.");
}

$caminho = "../midia/" . $_POST["midia"];

if (file_exists($caminho) && is_file($caminho)) {
    unlink($caminho);
}

voltarPagina("../admin.php");
?>