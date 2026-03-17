<?php
session_start();
if ($_SESSION['funcao'] !== 'Adm') {
    http_response_code(403);
    echo json_encode([]);
    exit;
}

include 'includenuvem.php'; // ajuste se necessário

$sql = "SELECT idusuario, usuario, funcao, status, whatsapp FROM tabusuario ORDER BY usuario";
$res = mysqli_query($conn, $sql);
$usuarios = [];

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $usuarios[] = [
            'idusuario' => $row['idusuario'],
            'usuario' => $row['usuario'],
            'funcao' => $row['funcao'],
            'status' => $row['status'],
            'whatsapp' => $row['whatsapp']
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($usuarios);
?>