<?php
require_once 'funcoes.php';

if (!isset($_POST["titulo"], $_FILES["midia"], $_POST["descricao"])) {
    voltarPagina("../index.php");
}

if (empty($_POST["titulo"]) || empty($_POST["descricao"])) {
    voltarPagina("../index.php");
}

$titulo = $_POST["titulo"];
$midia = $_FILES["midia"];
$descricao = $_POST["descricao"];

$nome_midia = uniqid() . "_" . basename($midia["name"]);
$caminho = "../midia/" . $nome_midia;

if (!move_uploaded_file($midia["tmp_name"], $caminho)) {
    exit("Erro ao salvar a mídia.");
}

$conn = conectar_bd();

$sql = "INSERT INTO post (titulo, midia, descricao)
        VALUES (:titulo, :midia, :descricao)";

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":titulo" => $titulo, ":midia" => $nome_midia, "descricao" => $descricao]);
} catch (PDOException $e) {
    exit("Erro na conexão com o banco de dados." . $e -> getMessage());
    unlink($caminho);
}

voltarPagina("../index.php");
?>