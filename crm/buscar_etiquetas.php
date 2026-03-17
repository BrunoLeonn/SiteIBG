<?php
require_once 'includeibg.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// ⚙️ Ativar exibição de erros (remova em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Caminho do log
$logFile = __DIR__ . '/logs/buscar_etiquetas_error.txt';

try {
    if (!$conn) {
        throw new Exception("Conexão com o banco não estabelecida.");
    }

    $sql = "
        SELECT 
            contato,
            etiqueta,
            MAX(criado_em) AS atualizado_em
        FROM conversas
        GROUP BY contato, etiqueta
        ORDER BY atualizado_em DESC
    ";

    $res = mysqli_query($conn, $sql);

    if (!$res) {
        throw new Exception("Erro na consulta SQL: " . mysqli_error($conn));
    }

    $conversas = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $conversas[] = $row;
    }

    echo json_encode(['status' => 'ok', 'conversas' => $conversas], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    // Loga erro detalhado
    file_put_contents($logFile, date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . "\n", FILE_APPEND);

    http_response_code(500);
    echo json_encode([
        'status' => 'erro',
        'mensagem' => 'Erro ao buscar etiquetas.',
        'detalhe' => $e->getMessage()
    ]);
}
?>
