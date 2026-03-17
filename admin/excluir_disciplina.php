<?php
include '../include.php'; // Certifique-se de incluir a conexão com o banco
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Corrigido o fechamento do parêntese no var_dump()
$iddisc = ($_POST['iddisc']);
if (isset($_POST['iddisc'])) {
    $idDisciplina = $_POST['iddisc'];

    // Query para excluir a disciplina
    $sql = "DELETE FROM disciplinas WHERE iddisciplina = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) { // Verifica se a preparação foi bem-sucedida
        mysqli_stmt_bind_param($stmt, "i", $idDisciplina);

        if (mysqli_stmt_execute($stmt)) {
            echo 'ok';
			
        } else {
            echo "error";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "error";
    }
}


header('Location:cursos.php');
			exit;


?>
