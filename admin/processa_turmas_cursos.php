<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idcurso = isset($_POST['idcurso']) ? (int)$_POST['idcurso'] : 0;
    $turmas = isset($_POST['turma']) ? $_POST['turma'] : [];
    $nometurma = isset($_POST['nometurma']) ? $_POST['nometurma'] : [];

    if ($idprof > 0 && !empty($cursos) && is_array($cursos) && is_array($nomecursos)) {
        $sql = "INSERT INTO prof_turma (idcurso,idturma,nometurma) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            foreach ($cursos as $key => $idcurso) {
                $idcurso = (int) $idcurso;
                $nomecurso = isset($nomecursos[$key]) ? trim($nomecursos[$key]) : '';

                mysqli_stmt_bind_param($stmt, "iis", $idcurso, $idturma, $nometurma);

                if (!mysqli_stmt_execute($stmt)) {
                    echo "Erro ao inserir curso: " . mysqli_stmt_error($stmt);
                }
            }
            echo "Turma associada com sucesso!";
            mysqli_stmt_close($stmt);
        } else {
            echo "Erro ao preparar a query: " . mysqli_error($conn);
        }
    } else {
        echo "Preencha os campos corretamente.";
    }

    mysqli_close($conn);
    header('Location: cursos.php'); 
    exit;
}
?>
