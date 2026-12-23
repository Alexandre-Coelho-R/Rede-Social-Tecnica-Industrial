<?php

require_once '../includes/funcoes.php';

$conn = conectar_bd();

$sql = "DELETE FROM post WHERE id=:id";

try {
    $variavel = $conn -> prepare($sql);
    $variavel -> execute([":id" => $_POST["id"]]);
} catch (PDOException $e) {
    exit("Erro na conexão com o banco de dados.");
}

header("Location: ../admin.php");
exit;
?>