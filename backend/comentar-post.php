<?php
require_once 'funcoes.php';

if (!isset($_POST["id"], $_POST["comentario"])) voltarPagina("../index.php");
$fk_post = $_POST["id"];
$texto = trim($_POST["comentario"]);
if (empty($texto)) voltarPagina("../index.php");

$conn = conectar_bd();

$sql = "INSERT INTO comentario (fk_post, texto)
        VALUES (:fk_post, :texto)";

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":fk_post" => $fk_post, ":texto" => $texto]);
} catch (PDOException $e) {
    exit("Erro na conexão com o banco de dados.");
}

voltarPagina("../index.php#form-$id");
?>