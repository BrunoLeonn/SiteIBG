<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

if (!isset($_POST['idaluno'], $_POST['nota'], $_POST['nota2'], $_POST['idcurso'], $_POST['idturma'], $_POST['iddisciplina'])) {
    die("Erro: Dados incompletos.");
}

$iddisciplina = $_POST['iddisciplina'];
$idturma = $_POST['idturma'];
$idcurso = $_POST['idcurso'];
$idprof = $_POST['idprof'];

foreach ($_POST['idaluno'] as $idaluno) {
    $nota = isset($_POST['nota'][$idaluno]) && $_POST['nota'][$idaluno] !== '' ? floatval($_POST['nota'][$idaluno]) : null;
    $nota2 = isset($_POST['nota2'][$idaluno]) && $_POST['nota2'][$idaluno] !== '' ? floatval($_POST['nota2'][$idaluno]) : null;
    $rec = isset($_POST['notarec'][$idaluno]) && $_POST['notarec'][$idaluno] !== '' ? floatval($_POST['notarec'][$idaluno]) : null;
    $faltas = isset($_POST['faltas'][$idaluno]) && $_POST['faltas'][$idaluno] !== '' ? intval($_POST['faltas'][$idaluno]) : 0;

    // Cálculo da média apenas se ambas as notas forem válidas
    if ($nota !== null && $nota2 !== null) {
        $mediaOriginal = ($nota + $nota2) / 2;

        if ($rec !== null && $rec > 0) {
            $media = ($mediaOriginal < 7) ? $rec : $mediaOriginal;
        } else {
            $media = $mediaOriginal;
        }

        $media = number_format($media, 2, '.', '');

        if ($media === null || $media == 0) {
            $resultado = null;
        } elseif ($mediaOriginal < 7 && ($rec === null || $rec == 0)) {
            $resultado = "Recuperação";
        } elseif ($media >= 7) {
            $resultado = "Aprovado";
        } else {
            $resultado = "Reprovado";
        }

    } else {
        $media = null;
        $resultado = null;
    }

    // Preparar SQL
    $sql = "UPDATE notas SET nota = ?, nota2 = ?, notarec = ?, faltas = ?, mediafinal = ?, resultado = ? WHERE iddisciplina = ? AND idaluno = ?";
    $stmt = mysqli_prepare($conn, $sql);

    // Vincular parâmetros considerando NULLs
    mysqli_stmt_bind_param($stmt, "dddidsii", $notaTmp, $nota2Tmp, $recTmp, $faltas, $mediaTmp, $resultado, $iddisciplina, $idaluno);

    // Substituir valores nulos por referências compatíveis com bind_param
    $notaTmp = $nota ?? null;
    $nota2Tmp = $nota2 ?? null;
    $recTmp = $rec ?? null;
    $mediaTmp = $media ?? null;

    // Tratamento para campos NULL no bind_param (em versões recentes do PHP e MySQLi isso funciona diretamente)
    if (!mysqli_stmt_execute($stmt)) {
        echo "Erro ao atualizar o aluno ID $idaluno: " . mysqli_stmt_error($stmt) . "<br>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
header("Location: boletimprof.php");
exit;
?>
