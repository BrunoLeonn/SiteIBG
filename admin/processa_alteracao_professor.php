<?php
include '../include.php';

$idprof = isset($_POST['novoProfessor']) ? trim($_POST['novoProfessor']) : '';
$iddisciplina = isset($_POST['iddisciplina']) ? trim($_POST['iddisciplina']) : '';
$idturma = isset($_POST['idturma']) ? trim($_POST['idturma']) : '';
$nomeprof = isset($_POST['profalt']) ? trim($_POST['profalt']) : ''; // Corrigido nome do campo

// Verifique se os dados necessários estão presentes
if (!empty($idprof) && !empty($iddisciplina) && !empty($idturma)) {

    // Verifica se já existe um registro para essa turma e disciplina
    $sqlCheck = "SELECT idprof FROM associaprof_disc 
                 WHERE idturma = '$idturma' AND iddisciplina = '$iddisciplina' 
                 LIMIT 1";
    $resCheck = mysqli_query($conn, $sqlCheck);

    if (mysqli_num_rows($resCheck) > 0) {
        // Já existe, então atualiza apenas o idprof
        $sqlUpdate = "UPDATE associaprof_disc 
                      SET idprof = '$idprof' ,nomeprof = '$nomeprof'
                      WHERE idturma = '$idturma' AND iddisciplina = '$iddisciplina'";
        mysqli_query($conn, $sqlUpdate);
    } else {
        // Não existe, então insere novo
        $sqlInsert = "INSERT INTO associaprof_disc (idprof, idturma, iddisciplina,nomeprof) 
                      VALUES ('$idprof', '$idturma', '$iddisciplina','$nomeprof')";
        mysqli_query($conn, $sqlInsert);
    }
}

// Fecha a conexão com o banco de dados
mysqli_close($conn);
header('Location:turmas.php');
exit;
?>
