<?php
include "include.php"; 

error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_set_charset($conn, "utf8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $iddisc = intval($_POST["iddiscfreq"]);
    $idturma = intval($_POST["idturmafreq"]);
    $idplano = intval($_POST["idplano"]);
	$tempo = intval($_POST["tempo"]);


    if (!empty($_POST["idaluno"])) {
        foreach ($_POST['idaluno'] as $idaluno) {
            $idaluno = intval($idaluno);
            $presmanual = isset($_POST['presmanuais'][$idaluno]) ? intval($_POST['presmanuais'][$idaluno]) : 0;
			$total_aulas = isset($_POST['tempo']) ? intval($_POST['tempo']) : 0;

if ($presmanual > 0) {
    $presenca = $presmanual;
    $falta = max(0, $total_aulas - $presmanual);
} else {
    $presenca = isset($_POST['presenca'][$idaluno]) ? intval($_POST['presenca'][$idaluno]) : 0;
    $falta = isset($_POST['falta'][$idaluno]) ? intval($_POST['falta'][$idaluno]) : 0;
}


            $justificativa = isset($_POST['justificativa'][$idaluno]) ? mysqli_real_escape_string($conn, $_POST['justificativa'][$idaluno]) : '';

            // Atualiza os dados na tabela de frequência
            $sql = "UPDATE frequencia 
                    SET presenca = $presenca, falta = $falta, qtdemanual = $presmanual, justificativa = '$justificativa'
                    WHERE idaluno = $idaluno  AND idplano = $idplano ";

            if (!mysqli_query($conn, $sql)) {
                echo "Erro ao atualizar frequência para o aluno $idaluno: " . mysqli_error($conn);
            }
        }

        // Redireciona após a conclusão do loop
        header("Location: indexprof.php");
        exit;
    } else {
        echo "Nenhum aluno foi selecionado.";
    }
}
?>
