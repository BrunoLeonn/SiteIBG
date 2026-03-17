<?php
include 'includenuvem.php';
mysqli_set_charset($conn, "utf8mb4");

$id = intval($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM kanban_etiquetas WHERE id=?");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    echo json_encode(['status' => $ok ? 'success' : 'error']);
} else {
    echo json_encode(['status' => 'error']);
}
