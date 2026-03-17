<?php
session_start();
include '../include.php'; // Conexão com o banco
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Salva os IDs na sessão
    if (isset($_POST['idaluno'])) {
        $_SESSION['idaluno'] = $_POST['idaluno'];
        $_SESSION['idcurso'] = $_POST['idcurso'];
        $_SESSION['idturma'] = $_POST['idturma'];
        $_SESSION['nomealuno'] = $_POST['nomealuno'];
    }

    $idaluno = $_SESSION['idaluno'] ?? null;
    $idcurso = $_SESSION['idcurso'] ?? null;
    $idturma = $_SESSION['idturma'] ?? null;
    $nomealuno = $_SESSION['nomealuno'] ?? null;
	$usuario = $_SESSION['usuario'];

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
    foreach ($_POST['nota'] as $iddisciplina => $nota) {
        $nota2 = $_POST['nota2'][$iddisciplina] ?? 0;
	    $rec = $_POST['notarec'][$iddisciplina] ?? 0;
        $faltas = $_POST['faltas'][$iddisciplina] ?? 0;

      // Trata valores como NULL se vierem em branco
$nota = (isset($_POST['nota'][$iddisciplina]) && $_POST['nota'][$iddisciplina] !== '') ? floatval($_POST['nota'][$iddisciplina]) : null;
$nota2 = (isset($_POST['nota2'][$iddisciplina]) && $_POST['nota2'][$iddisciplina] !== '') ? floatval($_POST['nota2'][$iddisciplina]) : null;
$rec = (isset($_POST['notarec'][$iddisciplina]) && $_POST['notarec'][$iddisciplina] !== '') ? floatval($_POST['notarec'][$iddisciplina]) : null;
$faltas = (isset($_POST['faltas'][$iddisciplina]) && $_POST['faltas'][$iddisciplina] !== '') ? intval($_POST['faltas'][$iddisciplina]) : 0;

// Só continua se alguma das notas for maior que zero
if ((is_null($nota) || $nota <= 0) && (is_null($nota2) || $nota2 <= 0) && (is_null($rec) || $rec <= 0)) {
    continue;
}

		
// Usa valor default se null para média
$mediaOriginal = (is_null($nota) ? 0 : $nota) + (is_null($nota2) ? 0 : $nota2);
$mediaOriginal = $mediaOriginal / 2;

if (!is_null($rec) && $rec > 0) {
    $media = ($mediaOriginal < 7) ? $rec : $mediaOriginal;
} else {
    $media = $mediaOriginal;
}

$media = number_format($media, 2, '.', '');

// Resultado
if ($media >= 7) {
    $resultado = "Aprovado";
} elseif ((is_null($rec) || $rec == 0) && $mediaOriginal < 7) {
    $resultado = "Recuperação";
} else {
    $resultado = "Reprovado";
}




        // Atualiza os dados no banco de forma segura
        $sqlUpdate = "UPDATE notas 
              SET nota = ?, nota2 = ?, notarec = ?, faltas = ?, mediafinal = ?, resultado = ?, usuario = ?  
              WHERE iddisciplina = ? AND idaluno = ?";

$stmt = mysqli_prepare($conn, $sqlUpdate);
mysqli_stmt_bind_param($stmt, "dddidssii", $nota, $nota2, $rec, $faltas, $media, $resultado, $usuario, $iddisciplina, $idaluno);

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) === -1) {
            echo "Erro ao atualizar notas: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_close($conn);

    // Redireciona para o boletim
    ob_start();
    $_SESSION['idturma'] = $idturma;
    $_SESSION['nomealuno'] = $nomealuno;
    header("Location: boletim.php");
    exit;
}



?>
