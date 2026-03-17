<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datas_raw = $_POST['dataaulas'] ?? '';
    $datas = array_map('trim', explode(',', $datas_raw));

    $idcurso = $_POST['idcurso'] ?? '';
    $idturma = $_POST['idturma'] ?? '';
    $iddisc = $_POST['disciplinabusca'] ?? '';
    $nomedisc = $_POST['nomedisc'] ?? '';
    $idprof = $_POST['idprof'] ?? '';
    $nomeprof = $_POST['nomeprof'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $horfinal = $_POST['horfinal'] ?? '';
    $naulas = $_POST['naulas'] ?? 1;
    $assunto = $_POST['assunto'] ?? '';
    $objetivo = $_POST['objetivo'] ?? '';
    $bibliog = $_POST['bibliog'] ?? '';

    if (empty($datas)) {
        die("Erro: Nenhuma data foi enviada.");
    }

    $inseridos = 0;
    $ultimo_idplano = null;

   foreach ($datas as $dataaula) {
    $dataaula = mysqli_real_escape_string($conn, $dataaula);

    $sql = "INSERT INTO plano_aula (
                idcurso, idturma, iddisciplina, disciplina,
                idprof, nomeprof, dataaula,
                horario, horfinal, naulas, assunto, objetivo, bibliog, statusplano
            ) VALUES (
                '$idcurso', '$idturma', '$iddisc', '$nomedisc',
                '$idprof', '$nomeprof', '$dataaula',
                '$horario', '$horfinal', '$naulas', '$assunto', '$objetivo', '$bibliog', 'Diário não entregue'
            )";

    $res = mysqli_query($conn, $sql);

    if ($res) {
        $idplano_inserido = mysqli_insert_id($conn);
        $inseridos++;

        // Inserir frequência para este plano_aula específico
        $sqlaluno = "SELECT idaluno, nomealuno FROM tabaluno WHERE idturma = '$idturma'";
        $resaluno = mysqli_query($conn, $sqlaluno);

        while ($rowaluno = mysqli_fetch_assoc($resaluno)) {
            $idaluno = $rowaluno['idaluno'];
            $nomealuno = mysqli_real_escape_string($conn, $rowaluno['nomealuno']);

            $sqlfreq = "INSERT INTO frequencia (idaluno, nomealuno, idplano, idturma, idprof, iddisc) 
                        VALUES ('$idaluno', '$nomealuno', '$idplano_inserido', '$idturma', '$idprof', '$iddisc')";
            mysqli_query($conn, $sqlfreq);
        }
    } else {
        die("Erro ao inserir plano de aula: " . mysqli_error($conn));
    }
}

    mysqli_close($conn);

    header("Location: cronograma.php");
    exit;
}


?>
