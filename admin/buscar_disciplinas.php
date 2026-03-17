<?php
include '../include.php'; // Inclua seu arquivo de conexão
mysqli_set_charset($conn, "utf8");
$idcurso = $_GET['idcurso'];
$sqldisc = "SELECT iddisciplina,nomedisciplina FROM disciplinas WHERE idcurso = '$idcurso'";
$resdisc = mysqli_query($conn, $sqldisc);

echo '<option value="">Selecione a disciplina</option>';
while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
    $nomedisciplina = $rowdisc['nomedisciplina'];
	$iddisciplina = $rowdisc['iddisciplina'];
    echo "<option value='$iddisciplina'>$nomedisciplina</option>";
}
?>