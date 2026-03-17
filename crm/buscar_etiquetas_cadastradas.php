<?php
include 'includenuvem.php';
mysqli_set_charset($conn, "utf8mb4");

$sql = "SELECT id, nome, cor FROM kanban_etiquetas ORDER BY nome ASC";
$res = mysqli_query($conn, $sql);

$dados = [];
if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $dados[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($dados);
