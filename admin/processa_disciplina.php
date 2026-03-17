<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

// ===============================
// 🔹 Verifica se os dados foram enviados via POST
// ===============================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idcurso = intval($_POST['idcurso'] ?? 0);
    $nomedisciplinas = $_POST['nomedisciplina'] ?? [];

    if ($idcurso <= 0 || empty($nomedisciplinas)) {
        die('❌ Dados inválidos. Informe o curso e ao menos uma disciplina.');
    }

    // ===============================
    // 🔹 Loop pelas disciplinas recebidas
    // ===============================
    $sqlInsertDisc = "INSERT INTO disciplinas (idcurso, nomedisciplina, status) VALUES (?, ?, 'Ativo')";
    $stmtDisc = mysqli_prepare($conn, $sqlInsertDisc);

    if (!$stmtDisc) {
        die('Erro ao preparar query de disciplina: ' . mysqli_error($conn));
    }

    foreach ($nomedisciplinas as $disciplina) {
        $disciplina = trim($disciplina);
        if (empty($disciplina)) continue;

        // 1️⃣ Inserir disciplina
        mysqli_stmt_bind_param($stmtDisc, "is", $idcurso, $disciplina);
        if (!mysqli_stmt_execute($stmtDisc)) {
            echo "❌ Erro ao inserir disciplina: " . mysqli_stmt_error($stmtDisc);
            continue;
        }

        $iddisciplina = mysqli_insert_id($conn);

        // ===============================
        // 🔹 Buscar turmas e alunos do curso
        // ===============================
        $sqlTurmas = "SELECT DISTINCT t.idturma, t.nometurma
                      FROM tabaluno a
                      JOIN turmas t ON a.idturma = t.idturma
                      WHERE a.idcurso = ?";
        $stmtTurmas = mysqli_prepare($conn, $sqlTurmas);
        mysqli_stmt_bind_param($stmtTurmas, "i", $idcurso);
        mysqli_stmt_execute($stmtTurmas);
        $resTurmas = mysqli_stmt_get_result($stmtTurmas);

        while ($turma = mysqli_fetch_assoc($resTurmas)) {
            $idturma = $turma['idturma'];
            $nometurma = $turma['nometurma'];

            // 2️⃣ Buscar alunos da turma e do curso
            $sqlAlunos = "SELECT a.idaluno, a.nomealuno, a.turno, c.nomecurso
                          FROM tabaluno a
                          JOIN cursos c ON a.idcurso = c.idcurso
                          WHERE a.idcurso = ? AND a.idturma = ?";
            $stmtAlunos = mysqli_prepare($conn, $sqlAlunos);
            mysqli_stmt_bind_param($stmtAlunos, "ii", $idcurso, $idturma);
            mysqli_stmt_execute($stmtAlunos);
            $resAlunos = mysqli_stmt_get_result($stmtAlunos);

            while ($aluno = mysqli_fetch_assoc($resAlunos)) {
                $idaluno = $aluno['idaluno'];
                $nomealuno = $aluno['nomealuno'];
                $turno = $aluno['turno'];
                $nomecurso = $aluno['nomecurso'];

                // 3️⃣ Verifica ou cria boletim
                $sqlBoletim = "SELECT idboletim FROM boletim WHERE idaluno = ? AND idcurso = ? AND idturma = ?";
                $stmtBoletim = mysqli_prepare($conn, $sqlBoletim);
                mysqli_stmt_bind_param($stmtBoletim, "iii", $idaluno, $idcurso, $idturma);
                mysqli_stmt_execute($stmtBoletim);
                mysqli_stmt_bind_result($stmtBoletim, $idboletim);
                $boletimExiste = mysqli_stmt_fetch($stmtBoletim);
                mysqli_stmt_close($stmtBoletim);

                if (!$boletimExiste) {
                    $sqlInsertBoletim = "INSERT INTO boletim (idaluno, nomealuno, idcurso, curso, idturma, turma, turno, anoletivo)
                                         VALUES (?, ?, ?, ?, ?, ?, ?, YEAR(CURDATE()))";
                    $stmtInsertBoletim = mysqli_prepare($conn, $sqlInsertBoletim);
                    mysqli_stmt_bind_param($stmtInsertBoletim, "isissss",
                        $idaluno, $nomealuno, $idcurso, $nomecurso, $idturma, $nometurma, $turno);
                    mysqli_stmt_execute($stmtInsertBoletim);
                    $idboletim = mysqli_insert_id($conn);
                    mysqli_stmt_close($stmtInsertBoletim);
                }

                // 4️⃣ Cria registro na tabela notas se ainda não existir
                $sqlCheckNota = "SELECT COUNT(*) FROM notas WHERE idaluno = ? AND iddisciplina = ? AND idturma = ?";
                $stmtCheckNota = mysqli_prepare($conn, $sqlCheckNota);
                mysqli_stmt_bind_param($stmtCheckNota, "iii", $idaluno, $iddisciplina, $idturma);
                mysqli_stmt_execute($stmtCheckNota);
                mysqli_stmt_bind_result($stmtCheckNota, $countNota);
                mysqli_stmt_fetch($stmtCheckNota);
                mysqli_stmt_close($stmtCheckNota);

                if ($countNota == 0) {
                    $sqlInsertNota = "INSERT INTO notas (idboletim, idaluno, idcurso, idturma, iddisciplina)
                                      VALUES (?, ?, ?, ?, ?)";
                    $stmtInsertNota = mysqli_prepare($conn, $sqlInsertNota);
                    mysqli_stmt_bind_param($stmtInsertNota, "iiiii",
                        $idboletim, $idaluno, $idcurso, $idturma, $iddisciplina);
                    mysqli_stmt_execute($stmtInsertNota);
                    mysqli_stmt_close($stmtInsertNota);
                }
            }

            mysqli_stmt_close($stmtAlunos);
        }

        mysqli_stmt_close($stmtTurmas);
    }

    mysqli_stmt_close($stmtDisc);

    echo "<script>
        alert('✅ Disciplinas inseridas e notas criadas com sucesso para todos os alunos do curso.');
        window.location.href='cursos.php';
    </script>";
    exit;
}

// ===============================
// 🔹 Fecha conexão
// ===============================
mysqli_close($conn);
?>
