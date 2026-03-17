<?php
include 'includenuvem.php';
mysqli_set_charset($conn, "utf8mb4");

$id = intval($_POST['id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');

if ($id > 0 && $nome !== '') {
    $stmt = $conn->prepare("UPDATE kanban_etiquetas SET nome=? WHERE id=?");
    $stmt->bind_param("si", $nome, $id);
    $ok = $stmt->execute();
    echo json_encode(['status' => $ok ? 'success' : 'error']);
} else {
    echo json_encode(['status' => 'error']);
}
