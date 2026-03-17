<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método inválido']);
    exit;
}

$id = intval($_POST['idusuario'] ?? 0);
$usuario = trim($_POST['usuario'] ?? '');
$funcao = $_POST['funcao'] ?? '';
$status = $_POST['status'] ?? '';
$whatsapp = $_POST['whatsapp'] ?? '';
$senha = $_POST['senha'] ?? '';

if (!$id || !$usuario || !$funcao || !$status) {
    echo json_encode(['success' => false, 'error' => 'Dados inválidos']);
    exit;
}

// Formata WhatsApp
$whatsapp_limpo = preg_replace('/\D/', '', $whatsapp);
if ($whatsapp_limpo && substr($whatsapp_limpo, 0, 2) !== '55') {
    $whatsapp_limpo = '55' . $whatsapp_limpo;
}

include 'includenuvem.php';

// Monta SQL
$sql = "UPDATE tabusuario SET usuario=?, funcao=?, status=?, whatsapp=? ";
$params = [$usuario, $funcao, $status, $whatsapp_limpo];

// Só atualiza senha se for enviada
if (!empty($senha)) {
    $sql .= ", senha=?";
    $params[] = $senha;
}

$sql .= " WHERE idusuario=?";
$params[] = $id;

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, str_repeat('s', count($params) - 1) . 'i', ...$params);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => true, 'message' => 'Usuário atualizado com sucesso!']);
} else {
    echo json_encode(['success' => false, 'error' => 'Erro ao atualizar: ' . mysqli_error($conn)]);
}

mysqli_close($conn);
?>