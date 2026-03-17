<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idaluno = intval($_POST['idaluno']);
    $idcurso = intval($_POST['idcurso']);
    $idturma = intval($_POST['idturma']);

    // Buscar nome do aluno, nome do curso e turno (necessário para o boletim)
    $sql_info = "SELECT ta.nomealuno, ta.turno, c.nomecurso, t.nometurma 
                 FROM tabaluno ta
                 JOIN cursos c ON ta.idcurso = c.idcurso
                 JOIN turmas t ON ta.idturma = t.idturma
                 WHERE ta.idaluno = ?";
    $stmt_info = mysqli_prepare($conn, $sql_info);
    mysqli_stmt_bind_param($stmt_info, "i", $idaluno);
    mysqli_stmt_execute($stmt_info);
    $res_info = mysqli_stmt_get_result($stmt_info);
    $aluno = mysqli_fetch_assoc($res_info);
    mysqli_stmt_close($stmt_info);

    if (!$aluno) {
        echo "❌ Aluno não encontrado.";
        exit;
    }

    $nomealuno = $aluno['nomealuno'];
    $turno = $aluno['turno'];
    $nomecurso = $aluno['nomecurso'];
    $nometurma = $aluno['nometurma'];

    // Verifica se já existe boletim
    $sql_boletim = "SELECT idboletim FROM boletim WHERE idaluno = ? AND idcurso = ? AND idturma = ?";
    $stmt_boletim = mysqli_prepare($conn, $sql_boletim);
    mysqli_stmt_bind_param($stmt_boletim, "iii", $idaluno, $idcurso, $idturma);
    mysqli_stmt_execute($stmt_boletim);
    mysqli_stmt_bind_result($stmt_boletim, $idboletim);
    $boletim_existe = mysqli_stmt_fetch($stmt_boletim);
    mysqli_stmt_close($stmt_boletim);

    if (!$boletim_existe) {
        // Cria boletim
        $sql_insert_boletim = "INSERT INTO boletim (idaluno, nomealuno, idcurso, curso, idturma, turma, turno, anoletivo)
                               VALUES (?, ?, ?, ?, ?, ?, ?, YEAR(CURDATE()))";
        $stmt_insert_boletim = mysqli_prepare($conn, $sql_insert_boletim);
        mysqli_stmt_bind_param($stmt_insert_boletim, "isissss", $idaluno, $nomealuno, $idcurso, $nomecurso, $idturma, $nometurma, $turno);
        mysqli_stmt_execute($stmt_insert_boletim);
        $idboletim = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt_insert_boletim);
    }

    // Buscar disciplinas do curso
    $sql_disciplinas = "SELECT iddisciplina FROM disciplinas WHERE idcurso = ?";
    $stmt_disc = mysqli_prepare($conn, $sql_disciplinas);
    mysqli_stmt_bind_param($stmt_disc, "i", $idcurso);
    mysqli_stmt_execute($stmt_disc);
    $res_disc = mysqli_stmt_get_result($stmt_disc);
    mysqli_stmt_close($stmt_disc);

    $inseridas = 0;

    while ($disc = mysqli_fetch_assoc($res_disc)) {
        $iddisciplina = $disc['iddisciplina'];

        // Verifica se já existe nota
        $sql_check = "SELECT COUNT(*) FROM notas WHERE idaluno = ? AND iddisciplina = ? AND idturma = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "iii", $idaluno, $iddisciplina, $idturma);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_bind_result($stmt_check, $count);
        mysqli_stmt_fetch($stmt_check);
        mysqli_stmt_close($stmt_check);

        if ($count == 0) {
            // Insere na tabela notas
            $sql_insert = "INSERT INTO notas (idboletim, idaluno, idcurso, idturma, iddisciplina)
                           VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "iiiii", $idboletim, $idaluno, $idcurso, $idturma, $iddisciplina);
            mysqli_stmt_execute($stmt_insert);
            mysqli_stmt_close($stmt_insert);
            $inseridas++;
        }
    }

    echo "✅ $inseridas entrada(s) de nota inserida(s) com sucesso para o aluno <strong>$nomealuno</strong>.";
}
?>
