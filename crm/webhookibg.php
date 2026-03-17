<?php
require_once '../include.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// ======================================================
// 1️⃣ Recebimento do JSON
// ======================================================
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/logs/webhook_direto_raw.txt', date('Y-m-d H:i:s') . "\n" . $input . "\n\n", FILE_APPEND);

$data = json_decode($input, true);
if (!$data) {
    http_response_code(400);
    exit(json_encode(['status' => 'erro', 'msg' => 'JSON inválido']));
}

// ======================================================
// 2️⃣ Funções auxiliares
// ======================================================
function normalizarNumero($num) {
    $num = preg_replace('/\D/', '', $num);
    if (substr($num, 0, 2) === '55') $num = substr($num, 2);
    return $num;
}

function formatarNumeroEnvio($num) {
    $num = preg_replace('/\D/', '', $num);
    if (substr($num, 0, 2) !== '55') $num = '55' . $num;
    $num_sem_ddi = substr($num, 2);
    if (preg_match('/^(\d{2})(\d{8})$/', $num_sem_ddi, $m)) {
        $num = '55' . $m[1] . '9' . $m[2];
    }
    return $num;
}

function enviarDiretoBot($numero, $mensagem) {
    $payload = json_encode(['to' => $numero, 'body' => $mensagem], JSON_UNESCAPED_UNICODE);

    $ch = curl_init('http://localhost:3000/send');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_TIMEOUT => 10
    ]);

    $res = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    file_put_contents(__DIR__ . '/logs/webhook_direto_envio.txt',
        date('Y-m-d H:i:s') . " [HTTP $code]\n" . $payload . "\nResposta: " . ($res ?: '[sem resposta]') . "\nErro: " . ($err ?: '[nenhum]') . "\n\n",
        FILE_APPEND);
    return $code === 200;
}

// ======================================================
// 3️⃣ Extrai dados recebidos
// ======================================================
$from_full    = normalizarNumero($data['from'] ?? '');
$to_full      = normalizarNumero($data['to'] ?? '');
$nome_contato = trim($data['name'] ?? 'Contato desconhecido');
$texto        = trim($data['body'] ?? '');
$wamid        = $data['message_id'] ?? uniqid('msg_');
$media_nome   = $data['media_name'] ?? null;
$media_url    = $data['media_url'] ?? null;

if (empty($from_full) || empty($texto)) {
    http_response_code(200);
    exit(json_encode(['status' => 'ignorado', 'motivo' => 'sem remetente ou texto']));
}

// ======================================================
// 4️⃣ Busca ou cria conversa
// ======================================================
$idconversa = 0;
$stmt = $conn->prepare("SELECT id FROM conversas WHERE contato = ?");
$stmt->bind_param("s", $from_full);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $idconversa = $row['id'];
    $upd = $conn->prepare("UPDATE conversas SET mensagem = ?, meunumero = ?, criado_em = NOW(), statusconversa='recebida' WHERE id = ?");
    $upd->bind_param("ssi", $texto, $to_full, $idconversa);
    $upd->execute();
} else {
    $ins = $conn->prepare("
        INSERT INTO conversas (contato, meunumero, nome, mensagem, criado_em, statusconversa)
        VALUES (?, ?, ?, ?, NOW(), 'recebida')
    ");
    $ins->bind_param("ssss", $from_full, $to_full, $nome_contato, $texto);
    $ins->execute();
    $idconversa = $ins->insert_id;
}

// ======================================================
// 5️⃣ Evita duplicação de mensagem recebida
// ======================================================
$check = $conn->prepare("SELECT idmens FROM mensagens WHERE mid = ?");
$check->bind_param("s", $wamid);
$check->execute();
$resCheck = $check->get_result();

if ($resCheck->num_rows === 0) {
    $insMsg = $conn->prepare("
        INSERT INTO mensagens (idconversa, contato, mensagem, mid, criado_em, origem, media_nome, media_url)
        VALUES (?, ?, ?, ?, NOW(), 'recebida', ?, ?)
    ");
    $insMsg->bind_param("isssss", $idconversa, $from_full, $texto, $wamid, $media_nome, $media_url);
    $insMsg->execute();
}

// ======================================================
// 6️⃣ Verifica se o número é de aluno
// ======================================================
$sql = "SELECT idaluno, nomealuno, fone 
        FROM tabaluno 
        WHERE REPLACE(REPLACE(REPLACE(fone, ' ', ''), '-', ''), '+', '') LIKE ?";
$param = '%' . $from_full . '%';
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $param);
$stmt->execute();
$res = $stmt->get_result();

file_put_contents(__DIR__ . '/logs/sql_bot_debug.txt',
    "Número recebido: $from_full\nLinhas retornadas: " . $res->num_rows . "\n\n",
    FILE_APPEND);

// ======================================================
// 7️⃣ Define resposta automática
// ======================================================
if ($res->num_rows > 0) {
    $aluno = $res->fetch_assoc();
    $nome = $aluno['nomealuno'];
    $resposta = "Olá, *$nome*! 👋 Seja bem-vindo ao Instituto Bruno Gaspar.\n\nEscolha uma opção:\n💰 *Financeiro*\n📝 *Notas*\n📄 *Declarações*\n💬 *Atendente*";
} else {
    $resposta = "👋 Olá! Não encontramos seu cadastro.\nPor favor, envie seu *nome completo* para iniciarmos o atendimento.";
}

// ======================================================
// 8️⃣ Registra e envia
// ======================================================
$midResp = uniqid('resp_');
$insResp = $conn->prepare("
    INSERT INTO mensagens (idconversa, contato, mensagem, mid, criado_em, origem)
    VALUES (?, ?, ?, ?, NOW(), 'enviada')
");
$insResp->bind_param("isss", $idconversa, $from_full, $resposta, $midResp);
$insResp->execute();

// Atualiza conversa
$upd = $conn->prepare("UPDATE conversas SET mensagem=?, statusconversa='enviadas', criado_em=NOW() WHERE id=?");
$upd->bind_param("si", $resposta, $idconversa);
$upd->execute();

// Envio direto para o bot
$numero_envio = formatarNumeroEnvio($from_full);
$enviado = enviarDiretoBot($numero_envio, $resposta);

// ======================================================
// 9️⃣ Resposta final
// ======================================================
http_response_code(200);
echo json_encode([
    'status' => $enviado ? 'ok' : 'erro_envio',
    'numero' => $numero_envio,
    'mensagem' => $resposta
]);
?>
