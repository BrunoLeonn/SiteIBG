<?php
require_once '../include.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// ======================================================
// 1️⃣ Recebimento do JSON
// ======================================================
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/logs/webhook_bot_raw.txt', date('Y-m-d H:i:s') . "\n" . $input . "\n\n", FILE_APPEND);

$data = json_decode($input, true);
if (!$data) {
    http_response_code(400);
    exit(json_encode(['status' => 'erro', 'msg' => 'JSON inválido']));
}

// ======================================================
// 2️⃣ Normalização de números
// ======================================================
function normalizarNumero($num) {
    $num = preg_replace('/\D/', '', $num);
    if (substr($num, 0, 2) === '55') {
        $num = substr($num, 2);
    }
    return $num;
}

$from_full   = normalizarNumero($data['from'] ?? '');
$to_full     = normalizarNumero($data['to'] ?? '');
$nome_contato = trim($data['name'] ?? 'Contato desconhecido');
$texto       = trim($data['body'] ?? '');
$tipo        = $data['type'] ?? 'text';
$wamid       = $data['message_id'] ?? uniqid('msg_');
$media_nome  = $data['media_name'] ?? null;
$media_url   = $data['media_url'] ?? null;

if (empty($from_full) || empty($texto)) {
    http_response_code(200);
    exit(json_encode(['status' => 'ignorado', 'motivo' => 'sem remetente ou texto']));
}

// ======================================================
// 3️⃣ Busca ou cria conversa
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
// 4️⃣ Evita duplicação de mensagem recebida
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
// 5️⃣ Verifica se o número é de aluno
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
// 6️⃣ Gera resposta automática
// ======================================================
if ($res->num_rows > 0) {
    $aluno = $res->fetch_assoc();
    $nome = $aluno['nomealuno'];
    $resposta = "Olá, *$nome*! 👋 Seja bem-vindo ao Instituto Bruno Gaspar.\n\nEscolha uma opção:\n💰 *Financeiro*\n📝 *Notas*\n📄 *Declarações*\n💬 *Atendente*";
} else {
    $resposta = "👋 Olá! Não encontramos seu cadastro.\nPor favor, envie seu *nome completo* para iniciarmos o atendimento.";
}

// ======================================================
// 7️⃣ Registra mensagem enviada no banco
// ======================================================
$insResp = $conn->prepare("
    INSERT INTO mensagens (idconversa, contato, mensagem, mid, criado_em, origem, media_nome, media_url)
    VALUES (?, ?, ?, ?, NOW(), 'enviada', NULL, NULL)
");
$midResp = uniqid('resp_');
$insResp->bind_param("isss", $idconversa, $from_full, $resposta, $midResp);
$insResp->execute();

// Atualiza conversa para status "enviadas"
$updStatus = $conn->prepare("
    UPDATE conversas 
    SET mensagem = ?, statusconversa = 'enviadas', criado_em = NOW() 
    WHERE id = ?
");
$updStatus->bind_param("si", $resposta, $idconversa);
$updStatus->execute();


// ======================================================
// 8️⃣ Escreve no log para o bot enviar (com +55 para WhatsApp)
// ======================================================
$numero_envio = (substr($from_full, 0, 2) === '55') ? $from_full : '55' . $from_full;

$payload = [
    'to' => $numero_envio,
    'body' => $resposta
];

file_put_contents(__DIR__ . '/logs/webhook_bot_out.txt', json_encode($payload, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND);



// ======================================================
// 9️⃣ Finaliza
// ======================================================
http_response_code(200);
echo json_encode(['status' => 'ok', 'msg' => 'Mensagem recebida, respondida e registrada']);
?>
