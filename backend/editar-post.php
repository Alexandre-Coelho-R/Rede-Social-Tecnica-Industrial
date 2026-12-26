<?php

require_once 'funcoes.php';

if (!isset($_POST["id"], $_POST["titulo"], $_POST["descricao"])) exit("Dados incompletos.");
if (empty($_POST["titulo"]) || empty($_POST["descricao"])) voltarPagina("../index.php");

$id = $_POST["id"];
$titulo = $_POST["titulo"];
$descricao = $_POST["descricao"];

$conn = conectar_bd();

// Se tiver anexado mídia
if (isset($_FILES["midia"])) {
    $caminho_original = "../midia/" . $_POST["caminho_original"];
    if (file_exists($caminho_original) && is_file($caminho_original)) unlink($caminho_original);

    $midia = $_FILES["midia"];
    $nome_midia = uniqid() . "_" . basename($midia["name"]);
    $caminho = "../midia/" . $nome_midia;

    if (!move_uploaded_file($midia["tmp_name"], $caminho)) {
        exit("Erro ao salvar a mídia.");
    }

    $sql = "UPDATE post
            SET titulo=:titulo, descricao=:descricao, midia=:midia
            WHERE id=:id";

    try {
        $variavel = $conn -> prepare($sql);
        $variavel -> execute([":titulo" => $titulo, ":midia" => $nome_midia, "descricao" => $descricao, ":id" => $id]);
    } catch (PDOException $e) {
        exit("Erro na conexão com o banco de dados." . $e -> getMessage());
        unlink($caminho);
    }
}
// Se não tiver anexado mídia
else {
    $sql = "UPDATE post
            SET titulo=:titulo, descricao=:descricao
            WHERE id=:id";

    try {
        $variavel = $conn -> prepare($sql);
        $variavel -> execute([":titulo" => $titulo, ":descricao" => $descricao, ":id" => $id]);
    } catch (PDOException $e) {
        exit("Erro na conexão com o banco de dados2." . $e -> getMessage());
    }
}

voltarPagina("../admin.php");
?>