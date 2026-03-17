<?php
include '../include.php'; // Inclua seu arquivo de conexão

$idplano = $_GET['idplano'];
$sqlplano = "SELECT * FROM planos_aula WHERE idplano = '$idplano'";
$resplano = mysqli_query($conn, $sqlplano);

if ($rowplano = mysqli_fetch_assoc($resplano)) {
    echo json_encode($rowplano);
} else {
    echo json_encode(null);
}
?>