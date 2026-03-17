<?php
include '../conexao.php'; // Certifique-se de incluir o arquivo de conexão

if (isset($_GET['idcurso'])) {
    $idcurso = (int)$_GET['idcurso'];

    // Consultar curso
    $sqlCurso = "SELECT * FROM cursos WHERE idcurso = $idcurso";
    $resultCurso = mysqli_query($conn, $sqlCurso);
    $curso = mysqli_fetch_assoc($resultCurso);

    // Consultar disciplinas associadas
    $sqlDisciplinas = "SELECT nomedisciplina FROM disciplinas WHERE idcurso = $idcurso";
    $resultDisciplinas = mysqli_query($conn, $sqlDisciplinas);
    $disciplinas = [];
    if ($resultDisciplinas && mysqli_num_rows($resultDisciplinas) > 0) {
        while ($disciplina = mysqli_fetch_assoc($resultDisciplinas)) {
            $disciplinas[] = $disciplina;
        }
    }

    // Retornar dados em formato JSON
    echo json_encode([
        'nomecurso' => $curso['nomecurso'] ?? '',
        'valorcurso' => $curso['valorcurso'] ?? '',
        'disciplinas' => $disciplinas
    ]);
}
?>
