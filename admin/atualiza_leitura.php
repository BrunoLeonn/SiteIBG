<?php
include '../include.php';
var_dump($_POST);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idinscricao'])) {
    $id = intval($_POST['idinscricao']);

    $sql = "UPDATE tabinscricoes SET status = 'Lido' WHERE idinscricao = $id";

    mysqli_query($conn, $sql); // se quiser pode tratar erro, mas sem echo
}

header('Location: index.php');
exit;
?>
