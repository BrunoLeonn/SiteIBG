<?php
// buscar_plano_aula.php

// Inclua o arquivo de conexão com o banco de dados
include 'include.php';

if (isset($_GET['idplano'])) {
    $idplano = $_GET['idplano'];

    $sqlplano = "SELECT * FROM plano_aula WHERE idplano = '$idplano'";
    $resplano = mysqli_query($conn, $sqlplano);

    if ($rowplano = mysqli_fetch_assoc($resplano)) {
        // Retorne os dados do plano de aula como JSON
        echo json_encode($rowplano);
    } else {
        echo json_encode(['error' => 'Plano de aula não encontrado']);
    }
} else {
    echo json_encode(['error' => 'ID do plano de aula não fornecido']);
}
?>