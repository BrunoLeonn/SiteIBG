<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idprof = isset($_POST['idprof']) ? (int)$_POST['idprof'] : 0;
    $cursos = isset($_POST['curso']) ? $_POST['curso'] : [];
    $nomecursos = isset($_POST['nomecurso']) ? $_POST['nomecurso'] : [];

    if ($idprof > 0 && !empty($cursos) && is_array($cursos) && is_array($nomecursos)) {
        $sql = "INSERT INTO prof_cursos (idcurso, idprof, nomecurso) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            foreach ($cursos as $key => $idcurso) {
                $idcurso = (int) $idcurso;
                $nomecurso = isset($nomecursos[$key]) ? trim($nomecursos[$key]) : '';

                mysqli_stmt_bind_param($stmt, "iis", $idcurso, $idprof, $nomecurso);

                if (!mysqli_stmt_execute($stmt)) {
                    echo "Erro ao inserir curso: " . mysqli_stmt_error($stmt);
                }
            }
            echo "Cursos associados ao professor com sucesso!";
            mysqli_stmt_close($stmt);
        } else {
            echo "Erro ao preparar a query: " . mysqli_error($conn);
        }
    } else {
        echo "Preencha os campos corretamente.";
    }

    mysqli_close($conn);
    header('Location: prof.php'); 
    exit;
}
?>
