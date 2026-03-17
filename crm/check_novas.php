<?php
require_once 'includeibg.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// Ativa exibição de erros (desative em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Log file
$logFile = __DIR__ . '/logs/buscar_novas_error.txt';

try {
    // Verifica conexão
    if (!$conn) {
        throw new Exception('Erro: conexão com o banco não estabelecida.');
    }

    // Busca mensagens novas
    $sql = "SELECT * FROM mensagens WHERE origem='nova' ORDER BY criado_em DESC";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        throw new Exception('Erro na consulta SQL: ' . mysqli_error($conn));
    }

    $mensagens = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $mensagens[] = $row;
    }

    // Atualiza status para "lida" (apenas se houver novas)
    if (!empty($mensagens)) {
        $upd = "UPDATE mensagens SET origem='lida' WHERE origem='nova'";
        if (!mysqli_query($conn, $upd)) {
            throw new Exception('Erro ao atualizar status: ' . mysqli_error($conn));
        }
    }

    // Retorno JSON válido
    echo json_encode(['status' => 'ok', 'dados' => $mensagens], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    // Loga o erro e responde adequadamente
    file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(500);
    echo json_encode(['status' => 'erro', 'mensagem' => $e->getMessage()]);
}
?>
