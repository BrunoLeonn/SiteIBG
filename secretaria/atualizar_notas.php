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

    $idaluno   = $_SESSION['idaluno'] ?? null;
    $idcurso   = $_SESSION['idcurso'] ?? null;
    $idturma   = $_SESSION['idturma'] ?? null;
    $nomealuno = $_SESSION['nomealuno'] ?? null;
    $usuario   = $_SESSION['usuario'];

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

        // Normaliza dados recebidos
        $nota   = (isset($_POST['nota'][$iddisciplina])   && $_POST['nota'][$iddisciplina]   !== '') ? floatval($_POST['nota'][$iddisciplina])   : null;
        $nota2  = (isset($_POST['nota2'][$iddisciplina])  && $_POST['nota2'][$iddisciplina]  !== '') ? floatval($_POST['nota2'][$iddisciplina])  : null;
        $rec    = (isset($_POST['notarec'][$iddisciplina])&& $_POST['notarec'][$iddisciplina]!== '') ? floatval($_POST['notarec'][$iddisciplina]): null;
        $faltas = (isset($_POST['faltas'][$iddisciplina]) && $_POST['faltas'][$iddisciplina] !== '') ? intval($_POST['faltas'][$iddisciplina])   : 0;

        // === Cálculo da média ===
        $notasValidas = 0;
        $somaNotas    = 0;

        if (!is_null($nota)) {
            $somaNotas += $nota;
            $notasValidas++;
        }
        if (!is_null($nota2)) {
            $somaNotas += $nota2;
            $notasValidas++;
        }

        $mediaOriginal = $notasValidas > 0 ? $somaNotas / $notasValidas : null;

        if (!is_null($rec) && $rec > 0) {
            $media = ($mediaOriginal !== null && $mediaOriginal < 7) ? $rec : $mediaOriginal;
        } else {
            $media = $mediaOriginal;
        }

        $media = $media !== null ? number_format($media, 2, '.', '') : null;

        // === Resultado ===
        if ($media !== null && $media >= 7) {
            $resultado = "Aprovado";
        } elseif ($media !== null && (is_null($rec) || $rec == 0) && $media < 7) {
            $resultado = "Recuperação";
        } elseif ($media !== null) {
            $resultado = "Reprovado";
        } else {
            $resultado = "Em andamento";
        }

        // === Monta UPDATE dinâmico ===
        $campos  = [];
        $tipos   = "";
        $valores = [];

        // NOTA 1
        if (isset($_POST['nota'][$iddisciplina])) {
            if ($_POST['nota'][$iddisciplina] === '') {
                $campos[] = "nota = NULL";
            } else {
                $campos[] = "nota = ?";
                $tipos   .= "d";
                $valores[] = $nota;
            }
        }

        // NOTA 2
        if (isset($_POST['nota2'][$iddisciplina])) {
            if ($_POST['nota2'][$iddisciplina] === '') {
                $campos[] = "nota2 = NULL";
            } else {
                $campos[] = "nota2 = ?";
                $tipos   .= "d";
                $valores[] = $nota2;
            }
        }

        // RECUPERAÇÃO
        if (isset($_POST['notarec'][$iddisciplina])) {
            if ($_POST['notarec'][$iddisciplina] === '') {
                $campos[] = "notarec = NULL";
            } else {
                $campos[] = "notarec = ?";
                $tipos   .= "d";
                $valores[] = $rec;
            }
        }

        // FALTAS (sempre atualiza)
        $campos[] = "faltas = ?";
        $tipos   .= "i";
        $valores[] = $faltas;

        // Média
        if ($media === null) {
            $campos[] = "mediafinal = NULL";
        } else {
            $campos[] = "mediafinal = ?";
            $tipos   .= "d";
            $valores[] = $media;
        }

        // Resultado
        $campos[] = "resultado = ?";
        $tipos   .= "s";
        $valores[] = $resultado;

        // Usuário
        $campos[] = "usuario = ?";
        $tipos   .= "s";
        $valores[] = $usuario;

        // WHERE
        $tipos   .= "ii";
        $valores[] = $iddisciplina;
        $valores[] = $idaluno;

        // SQL final
        $sqlUpdate = "UPDATE notas SET " . implode(", ", $campos) . " 
                      WHERE iddisciplina = ? AND idaluno = ?";

        $stmt = mysqli_prepare($conn, $sqlUpdate);

        if (!empty($valores)) {
            mysqli_stmt_bind_param($stmt, $tipos, ...$valores);
        }

        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_errno($stmt)) {
            echo "Erro ao atualizar notas: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }

    // Fecha conexão fora do foreach
    mysqli_close($conn);

    // Redireciona para o boletim
    $_SESSION['idturma'] = $idturma;
    $_SESSION['nomealuno'] = $nomealuno;
    header("Location: boletim.php");
    exit;
}
?>
