<?php
include '../include.php'; // Inclua seu arquivo de conexão
mysqli_set_charset($conn, "utf8");
$idcurso = $_GET['idcurso'];

$sqlprof = "SELECT * FROM professores ";
$resprof = mysqli_query($conn, $sqlprof);

echo '<option value="">Selecione o professor</option>';
while ($rowprof = mysqli_fetch_assoc($resprof)) {
    $idprof = $rowprof['idprof'];
    $nomeprof = $rowprof['nomeprof'];
    echo "<option value='$idprof'>$nomeprof</option>";
}
?>