<?php
require_once 'includeibg.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// ⚙️ Ativar erros (remova em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$logFile = __DIR__ . '/logs/buscar_novas_error.txt';

try {
    if (!$conn) {
        throw new Exception("Conexão com o banco não estabelecida.");
    }

    // 📅 Último horário verificado
    $ultimoCheck = $_GET['ultimoCheck'] ?? date('Y-m-d H:i:s', strtotime('-10 minutes'));

    // 🔍 Busca conversas recentes (criadas ou atualizadas)
    $sql = "
        SELECT 
            id, contato, nome, etiqueta, mensagem, meunumero, criado_em
        FROM conversas
        WHERE (criado_em > ? OR atualizado_em > ?)
        ORDER BY atualizado_em DESC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $ultimoCheck, $ultimoCheck);
    $stmt->execute();
    $res = $stmt->get_result();

    $dados = [];
    while ($row = $res->fetch_assoc()) {
        $dados[] = $row;
    }

    echo json_encode(['status' => 'ok', 'novas_conversas' => $dados], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    // 🧾 Grava log detalhado
    file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . "\n", FILE_APPEND);

    http_response_code(500);
    echo json_encode(['status' => 'erro', 'mensagem' => $e->getMessage()]);
}
?>
