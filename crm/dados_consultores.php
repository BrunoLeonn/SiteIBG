<?php
include "includenuvem.php"; // seu arquivo de conexão com $conn

// === Filtros opcionais vindos da página mãe ===
$data_inicial = $_GET['data_inicial'] ?? null;
$data_final = $_GET['data_final'] ?? null;

// Validar formato de data (Y-m-d)
$condicoes = [];
$params = [];
$types = "";

// Adicionar filtro de data inicial
if ($data_inicial && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_inicial)) {
    $condicoes[] = "data >= ?";
    $params[] = $data_inicial;
    $types .= "s";
}

// Adicionar filtro de data final
if ($data_final && preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_final)) {
    $condicoes[] = "data <= ?";
    $params[] = $data_final;
    $types .= "s";
}

// Montar WHERE dinâmico
$where = !empty($condicoes) ? "WHERE " . implode(" AND ", $condicoes) : "";

// Consulta: Total por consultor
$sql = "SELECT 
            consultor, 
            SUM(vlcomissao) AS total
        FROM cargas 
        $where
        GROUP BY consultor 
        HAVING total > 0
        ORDER BY total DESC";

// Preparar e executar
$stmt = mysqli_prepare($conn, $sql);
if ($stmt && $params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
$res = mysqli_stmt_execute($stmt) ? mysqli_stmt_get_result($stmt) : false;

// Verificar erro
if (!$res) {
    http_response_code(500);
    echo json_encode(["error" => "Erro na consulta: " . mysqli_error($conn)]);
    exit;
}

// Processar resultados
$dados = [];
while ($row = mysqli_fetch_assoc($res)) {
    $consultor = trim($row['consultor']) ?: 'Não informado';
    $total = (float)$row['total'];
    $dados[] = [
        'consultor' => $consultor,
        'total' => $total
    ];
}

// Fechar stmt
mysqli_stmt_close($stmt);

// === Gerar saída JSON compatível com Chart.js (barras horizontais) ===
$labels = array_column($dados, 'consultor');
$values = array_column($dados, 'total');

// Cores (cicladas)
$colors = ['#0d6efd', '#dc3545', '#20c997', '#ffc107', '#6f42c1', '#fd7e14', '#6c757d', '#198754'];
$backgroundColors = [];
for ($i = 0; $i < count($values); $i++) {
    $backgroundColors[] = $colors[$i % count($colors)];
}

// Estrutura de saída padrão para gráfico de barras
$resultado = [
    "labels" => $labels,
    "datasets" => [
        [
            "label" => "Comissão por Consultor",
            "data" => $values,
            "backgroundColor" => $backgroundColors
        ]
    ]
];

// Retornar JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
?>