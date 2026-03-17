<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método inválido']);
    exit;
}

include 'includenuvem.php';

// === PEGAR OS DADOS ENVIADOS PELO FORMULÁRIO ===
$usuario  = trim($_POST['usuario'] ?? '');
$senha    = $_POST['senha'] ?? '';
$funcao   = $_POST['funcao'] ?? '';
$status   = $_POST['status'] ?? '';
$whatsapp = $_POST['whatsapp'] ?? '';

// === VALIDAÇÃO BÁSICA DOS CAMPOS OBRIGATÓRIOS ===
if (empty($usuario) || empty($funcao) || empty($status)) {
    echo json_encode([
        'success' => false,
        'error' => 'Os campos Nome, Função e Status são obrigatórios.'
    ]);
    exit;
}

// === FORMATAR WHATSAPP COM 55 ===
$whatsapp_limpo = preg_replace('/\D/', '', $whatsapp);
if ($whatsapp_limpo && substr($whatsapp_limpo, 0, 2) !== '55') {
    $whatsapp_limpo = '55' . $whatsapp_limpo;
}

// === DEFINIR SENHA (se vazia, use padrão ou gere uma) ===
if (empty($senha)) {
    $senha = password_hash('123456', PASSWORD_DEFAULT); // Recomendado: senha padrão segura
} else {
    $senha = password_hash($senha, PASSWORD_DEFAULT); // Sempre use hash!
}

// === INSERIR NO BANCO ===
$sql = "INSERT INTO tabusuario (usuario, senha, funcao, status, whatsapp) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo json_encode([
        'success' => false,
        'error' => 'Erro ao preparar consulta: ' . mysqli_error($conn)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'sssss', $usuario, $senha, $funcao, $status, $whatsapp_limpo);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        'success' => true,
        'message' => 'Usuário cadastrado com sucesso!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Erro ao cadastrar: ' . mysqli_error($conn)
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>