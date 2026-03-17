<?php
require_once 'includenuvem.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 0);
error_reporting(E_ALL);

// ============================
// 🔍 FILTROS OPCIONAIS
// ============================
$filtros = [];

if (!empty($_GET['idusuario'])) {
    $idusuario = intval($_GET['idusuario']);
    $filtros[] = "idusuario = $idusuario";
}

if (!empty($_GET['nome'])) {
    $nome = mysqli_real_escape_string($conn, $_GET['nome']);
    $filtros[] = "nome LIKE '%$nome%'";
}

if (!empty($_GET['funcao'])) {
    $funcao = mysqli_real_escape_string($conn, $_GET['funcao']);
    $filtros[] = "funcao = '$funcao'";
}

$where = $filtros ? 'WHERE ' . implode(' AND ', $filtros) : '';

// ============================
// 🧭 CONSULTA
// ============================
$sql = "
    SELECT 
        idusuario,
        nome,
        email,
        funcao,
        telefone,
        whatsapp,
        usuario,
        senha,
        ativo,
        DATE_FORMAT(data_cadastro, '%d/%m/%Y %H:%i') AS data_cadastro
    FROM usuarios
    $where
    ORDER BY nome ASC
";

$res = mysqli_query($conn, $sql);

if (!$res) {
    echo json_encode(['status' => 'error', 'message' => 'Erro ao buscar usuários: ' . mysqli_error($conn)]);
    exit;
}

// ============================
// 📦 RETORNO JSON
// ============================
$usuarios = [];
while ($row = mysqli_fetch_assoc($res)) {
    $usuarios[] = $row;
}

echo json_encode([
    'status' => 'success',
    'total' => count($usuarios),
    'dados' => $usuarios
], JSON_UNESCAPED_UNICODE);
exit;
?>
