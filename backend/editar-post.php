<?php

require_once '../includes/funcoes.php';

$conn = conectar_bd();

if (!isset($_POST["id"], $_POST["titulo"], $_POST["descricao"])) exit("Dados incompletos.");

$id = $_POST["id"];
$titulo = $_POST["titulo"];
$descricao = $_POST["descricao"];

$sql = "UPDATE post
        SET titulo=:titulo, descricao=:descricao
        WHERE id=:id";

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":titulo" => $titulo, ":descricao" => $descricao, ":id" => $id]);
} catch (PDOException $e) {
    exit("Erro na conexão com o banco de dados.");
}

header("Location: ../admin.php");
exit;
?>