<?php
include "../include.php";

$idplano = mysqli_real_escape_string($conn, $_POST['idplano'] ?? 0);
$idturma = mysqli_real_escape_string($conn, $_POST['idturma'] ?? 0);

// Consulta SQL
$sql = "SELECT * From frequencia Where idplano = '$idplano' And idturma = '$idturma' ";
$resultado = mysqli_query($conn, $sql);
$sqlaluno = "Select idaluno,nomealuno,idturma From tabaluno Where idturma = '$idturma' ";
$resaluno = mysqli_query($conn,$sqlaluno);
$rowaluno = mysqli_fetch_assoc($resaluno);
$nomealuno = $rowaluno['nomealuno'];

if (mysqli_num_rows($resultado) > 0) {
    echo '<table class="table table-sm table-bordered mb-0">';
    echo '<thead><tr><th>Aluno</th><th>Pres</th><th>Falta</th><th>Just.</th></tr></thead><tbody>';
    
    while ($linha = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
            <td>{$rowaluno['nomealuno']}</td>
            <td>" . (!empty($linha['presenca']) ? '✔️' : '') . "</td>
            <td>" . (!empty($linha['falta']) ? '❌' : '') . "</td>
            <td>" . (!empty($linha['justificativa']) ? '✅' : '') . "</td>
            
        </tr>";
    }

    echo '</tbody></table>';
} else {
    echo "<p>Nenhuma frequência registrada para essa turma nesse plano.</p>";
}
?>
