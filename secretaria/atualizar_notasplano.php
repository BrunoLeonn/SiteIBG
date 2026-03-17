<?php
session_start();
include '../include.php'; // Conexão com o banco
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($conn)) {
    die("Erro: Falha na conexão com o banco de dados.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Salva os IDs na sessão
    if (isset($_POST['idaluno'], $_POST['idcurso'], $_POST['idturma'], $_POST['nomealuno'])) {
        $_SESSION['idaluno'] = $_POST['idaluno'];
        $_SESSION['idcurso'] = $_POST['idcurso'];
        $_SESSION['idturma'] = $_POST['idturma'];
        $_SESSION['nomealuno'] = $_POST['nomealuno'];
    }

    $idaluno = $_SESSION['idaluno'] ?? null;
    $idcurso = $_SESSION['idcurso'] ?? null;
    $idturma = $_SESSION['idturma'] ?? null;
    $nomealuno = $_SESSION['nomealuno'] ?? null;

    if (!$idaluno || !$idcurso) {
        die("Erro: ID do aluno ou curso não definido.");
    }

    // Verifica se o aluno possui registros na tabela 'notas'
    $checkSql = "SELECT COUNT(*) FROM notas WHERE idaluno = ?";
    $stmtCheck = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($stmtCheck, "i", $idaluno);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_bind_result($stmtCheck, $count);
    mysqli_stmt_fetch($stmtCheck);
    mysqli_stmt_close($stmtCheck);

    if ($count == 0) {
        die("Erro: Nenhuma nota encontrada para este aluno.");
    }

    // Atualiza os registros de cada disciplina
    if (isset($_POST['nota']) && is_array($_POST['nota'])) {
        foreach ($_POST['nota'] as $iddisciplina => $nota) {
            $nota2 = $_POST['nota2'][$iddisciplina] ?? 0;  // Nova nota
            $rec = $_POST['notarec'][$iddisciplina] ?? 0;
            $faltas = $_POST['faltas'][$iddisciplina] ?? 0;

            // Converte os valores corretamente
            $nota = is_numeric($nota) ? floatval($nota) : 0;
            $nota2 = is_numeric($nota2) ? floatval($nota2) : 0;
            $rec = is_numeric($rec) ? floatval($rec) : 0;
            $faltas = is_numeric($faltas) ? intval($faltas) : 0;

             // Calcula a média
if ($rec > 0) {
    $media = $rec; // Recuperação substitui a média
} else {
    $media = ($nota + $nota2) / 2;
}
$media = number_format($media, 2, '.', ''); // Garante duas casas decimais


       // Define o resultado com base na média
if ($media === null || $media == 0) {
    $resultado = null;
} elseif ($media >= 7) {
    $resultado = "Aprovado";
} else {
    $resultado = "Reprovado";
}
            // Atualiza os dados no banco de forma segura
            $sqlUpdate = "UPDATE notas 
                        SET nota = ?, nota2 = ?, notarec = ?, faltas = ?, mediafinal = ?, resultado = ?
                        WHERE iddisciplina = ? AND idaluno = ?";

            $stmt = mysqli_prepare($conn, $sqlUpdate);
            mysqli_stmt_bind_param($stmt, "dddidsii", $nota, $nota2, $rec, $faltas, $media, $resultado, $iddisciplina, $idaluno);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) === -1) {
                echo "Erro ao atualizar notas: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($conn);

    // Redireciona para o boletim
    $_SESSION['idturma'] = $idturma;
    $_SESSION['nomealuno'] = $nomealuno;
	$_SESSION['idaluno']= $idaluno;
    header("Location: boletimplano.php");
    exit;
}
?>
