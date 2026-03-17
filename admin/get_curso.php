<?php
include '../include.php'; // Arquivo de conexão com o banco

if (isset($_POST['idcurso'])) {
    $idcurso = $_POST['idcurso'];
var_dump($idcurso);
    // Buscar dados do curso
    $sqlCurso = "SELECT nomecurso, valorcurso FROM cursos WHERE idcurso = ?";
    $stmtCurso = $conn->prepare($sqlCurso);
    $stmtCurso->bind_param("i", $idcurso);
    $stmtCurso->execute();
    $resultCurso = $stmtCurso->get_result();
    $curso = $resultCurso->fetch_assoc();

    // Buscar disciplinas associadas
    $sqlDisciplinas = "SELECT iddisciplina, nome FROM disciplinas WHERE idcurso = ?";
    $stmtDisc = $conn->prepare($sqlDisciplinas);
    $stmtDisc->bind_param("i", $idcurso);
    $stmtDisc->execute();
    $resultDisc = $stmtDisc->get_result();

    $disciplinas = [];
    while ($row = $resultDisc->fetch_assoc()) {
        $disciplinas[] = $row;
    }

    // Retorna um JSON com os dados
    echo json_encode([
        "nomecurso" => $curso['nomecurso'],
        "valorcurso" => $curso['valorcurso'],
        "disciplinas" => $disciplinas
    ]);
}
?>
