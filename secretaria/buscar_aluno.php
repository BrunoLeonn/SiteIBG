<?php
include 'conexao.php'; // Certifique-se de conectar ao banco

if (isset($_GET['idaluno'])) {
    $idaluno = intval($_GET['idaluno']);
    $sql = "SELECT a.*, c.nomecurso, c.idcurso FROM tabcadaluno a 
            LEFT JOIN cursos c ON a.idcurso = c.idcurso 
            WHERE a.idaluno = $idaluno";
    $res = mysqli_query($conn, $sql);

    if ($res && $row = mysqli_fetch_assoc($res)) {
        echo json_encode($row);
    } else {
        echo json_encode(null);
    }
}
?>
