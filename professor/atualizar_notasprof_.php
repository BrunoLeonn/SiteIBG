<?php

session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");


// Verifica se os dados foram enviados corretamente
if (!isset($_POST['idaluno'], $_POST['nota'], $_POST['nota2'], $_POST['idcurso'], $_POST['idturma'], $_POST['iddisciplina'])) {
    die("Erro: Dados incompletos.");
}

$iddisciplina = $_POST['iddisciplina'];
$idturma = $_POST['idturma'];
$idcurso = $_POST['idcurso'];
$idprof = $_POST['idprof'];

// Percorre cada aluno e atualiza suas notas
foreach ($_POST['idaluno'] as $idaluno) {
    // Garante que cada aluno tenha notas associadas
    $nota = $_POST['nota'][$idaluno] ?? 0;
    $nota2 = $_POST['nota2'][$idaluno] ?? 0;
    $rec = $_POST['notarec'][$idaluno] ?? 0;
    $faltas = $_POST['faltas'][$idaluno] ?? 0;

    // Converte os valores corretamente
    $nota = is_numeric($nota) ? floatval($nota) : 0;
    $nota2 = is_numeric($nota2) ? floatval($nota2) : 0;
    $rec = is_numeric($rec) ? floatval($rec) : 0;
    $faltas = is_numeric($faltas) ? intval($faltas) : 0;

    // Calcula a média original antes da recuperação
        $mediaOriginal = ($nota + $nota2) / 2;		

            // Se há nota de recuperação, usamos ela na média final
            if ($rec !== null && $rec > 0) {
                $media = ($mediaOriginal < 7) ? $rec : $mediaOriginal;
            } else {
                $media = $mediaOriginal;
            }

            $media = number_format($media, 2, '.', '');

            // Define o resultado com base na média
            if ($media === null || $media == 0) {
                $resultado = null;
            } elseif ($mediaOriginal < 7 && ($rec === null || $rec == 0)) {
                $resultado = "Recuperação";
            } elseif ($media >= 7) {
                $resultado = "Aprovado";
            } else {
                $resultado = "Reprovado";
            }

    // Atualiza as notas do aluno na disciplina
    $sqlUpdate = "UPDATE notas 
                  SET nota = ?, nota2 = ?, notarec = ?, faltas = ?, mediafinal = ?, resultado = ?
                  WHERE iddisciplina = ? AND idaluno = ?";

    $stmt = mysqli_prepare($conn, $sqlUpdate);
    mysqli_stmt_bind_param($stmt, "dddidsii", $nota, $nota2, $rec, $faltas, $media, $resultado, $iddisciplina, $idaluno);

    if (!mysqli_stmt_execute($stmt)) {
        echo "Erro ao atualizar notas do aluno ID $idaluno: " . mysqli_stmt_error($stmt) . "<br>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
header("Location: boletimprof.php");
exit;

?>
