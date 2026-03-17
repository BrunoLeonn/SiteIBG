<?php
include '../include.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idcurso = $_POST['idcurso'];
    $nomecurso = $_POST['nomecurso'];
    $valorcurso = $_POST['valorcurso'];

    $sql = "UPDATE cursos SET nomecurso = ?, valorcurso = ? WHERE idcurso = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nomecurso, $valorcurso, $idcurso);

    if ($stmt->execute()) {
        header("Location: cursos.php?success=Curso atualizado!");
    } else {
        header("Location: cursos.php?error=Erro ao atualizar!");
    }
}
?>
