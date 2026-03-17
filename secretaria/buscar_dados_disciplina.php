<?php
include "../include.php"; // Conexão com o banco de dados

if (isset($_POST['idcurso']) && isset($_POST['disciplina'])) {
    $idcurso = $_POST['idcurso'];
    $disciplina = $_POST['disciplina'];

    $sql = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso' AND nomedisciplina = '$disciplina'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode($row); // Retorna os dados da disciplina
    } else {
        echo json_encode(["error" => "Nenhum dado encontrado para essa disciplina."]);
    }
} else {
    echo json_encode(["error" => "Parâmetros inválidos."]);
}
?>
