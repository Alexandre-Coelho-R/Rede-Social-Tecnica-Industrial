<?php
function conectar_bd() {   
    try {
        $conn = new PDO("pgsql:host=projetoscti.com.br;port=54432;dbname=cti_db;user=ra2557048;password=GV4H2M6ARl9tDj");
    } catch (PDOException $e) {
        exit("Erro na conexão com o banco de dados.");
    }

    return $conn;
}

function voltarPagina($pagina) {
    header("Location: " . $pagina);
    exit;
}
?>