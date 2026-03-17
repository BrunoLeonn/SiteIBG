<?php

include '../include.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idcurso = isset($_POST['idcurso']) ? $_POST['idcurso'] : null;
    $idturma = isset($_POST['idturma']) ? $_POST['idturma'] : null;

    // Retorna um JSON para que o JavaScript possa preencher o modal
    echo json_encode([
        "idcurso" => $idcurso,
        "idturma" => $idturma
    ]);
}
?>
