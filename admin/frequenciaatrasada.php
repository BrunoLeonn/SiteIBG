<?php
include '../include.php'; // ajusta o caminho se necessário
mysqli_set_charset($conn, "utf8");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


    $idplano = '106';
    $idturma = '12';
    $idprof = '72';
	$iddisc = '118';

    

    // Busca os alunos da turma
    $sqlaluno = "SELECT idaluno, nomealuno FROM tabaluno WHERE idturma = '$idturma'";
    $resaluno = mysqli_query($conn, $sqlaluno);

    if ($resaluno && mysqli_num_rows($resaluno) > 0) {
        $sucesso = 0;
        while ($row = mysqli_fetch_assoc($resaluno)) {
            $idaluno = $row['idaluno'];
            $nomealuno = mysqli_real_escape_string($conn, $row['nomealuno']);

            $sqlfreq = "INSERT INTO frequencia (idaluno, iddisc, nomealuno, idplano, idturma, idprof) 
                        VALUES ('$idaluno','$iddisc', '$nomealuno','$idplano', '$idturma', '$idprof')";
            $resfreq = mysqli_query($conn, $sqlfreq);

            if ($resfreq) {
                $sucesso++;
            } else {
                echo "Erro ao inserir frequência para aluno ID $idaluno: " . mysqli_error($conn) . "<br>";
            }
        }

        echo "$sucesso registros de frequência inseridos com sucesso.";
    } else {
        echo "Nenhum aluno encontrado para a turma $idturma.";
    }

    mysqli_close($conn);

?>
