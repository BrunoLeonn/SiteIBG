<?php 
include 'includenuvem.php'; // conexão com o banco
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

$response = [];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response = [
        'status' => 'error',
        'msg'    => 'Método inválido. Use POST.'
    ];
    echo json_encode($response);
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$cor  = trim($_POST['cor'] ?? '');

if (empty($nome) || empty($cor)) {
    $response = [
        'status' => 'error',
        'msg'    => 'Campos obrigatórios não preenchidos (nome ou cor ausente).'
    ];
    echo json_encode($response);
    exit; // ← interrompe execução aqui
}

// Define a próxima ordem
$sql_ordem = "SELECT COALESCE(MAX(ordem), 0) AS max_ordem FROM kanban_etiquetas";
$res_ordem = $conn->query($sql_ordem);
$row_ordem = $res_ordem->fetch_assoc();
$ordem = (int)$row_ordem['max_ordem'] + 1;

// Inserção segura
$stmt = $conn->prepare("INSERT INTO kanban_etiquetas (nome, ordem, cor) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $nome, $ordem, $cor);

if ($stmt->execute()) {
    $response = [
        'status' => 'success',
        'id'     => $stmt->insert_id,
        'nome'   => $nome,
        'ordem'  => $ordem,
        'cor'    => $cor
    ];
} else {
    $response = [
        'status' => 'error',
        'msg'    => 'Erro ao inserir: ' . $stmt->error
    ];
}

echo json_encode($response);
$stmt->close();
$conn->close();
exit;
?>
