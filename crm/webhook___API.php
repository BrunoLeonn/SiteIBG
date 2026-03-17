<?php
require_once '../include.php';
mysqli_set_charset($conn, "utf8mb4");
header('Content-Type: application/json; charset=utf-8');

// ======================================================
// ETAPA 1 — Verificação inicial do webhook (Meta)
// ======================================================
if (isset($_GET['hub_mode']) && $_GET['hub_mode'] === 'subscribe') {
    $verify_token = 'tokenInstituto';
    if ($_GET['hub_verify_token'] === $verify_token) {
        echo $_GET['hub_challenge'];
        exit;
    } else {
        http_response_code(403);
        exit("Token inválido");
    }
}

// ======================================================
// ETAPA 2 — Recebimento de mensagens
// ======================================================
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/logs/webhook_raw.txt', date('Y-m-d H:i:s') . "\n" . $input . "\n\n", FILE_APPEND);

$data = json_decode($input, true);
if (!isset($data['entry'][0]['changes'][0]['value'])) exit('Webhook vazio');

$value = $data['entry'][0]['changes'][0]['value'];
if (empty($value['messages'][0])) exit;

$msg = $value['messages'][0];

// ======================================================
// 🔍 Captura números e metadados
// ======================================================
$from_full = preg_replace('/\D/', '', $msg['from']);
$from_sem_55 = (substr($from_full, 0, 2) === '55') ? substr($from_full, 2) : $from_full;

$meu_full = preg_replace('/\D/', '', $value['metadata']['display_phone_number'] ?? '');
$meu_sem_55 = (substr($meu_full, 0, 2) === '55') ? substr($meu_full, 2) : $meu_full;

// ======================================================
// 📎 Processa conteúdo e mídia
// ======================================================
$texto = '';
$media_id = null;
$media_nome = null;
$media_url = null;
$type = $msg['type'] ?? 'text';
$wamid = $msg['id'] ?? uniqid('msg_');


switch ($type) {
    case 'text':
        $texto = trim($msg['text']['body'] ?? '');
        break;

    case 'image':
        $media_id = $msg['image']['id'] ?? null;
        $media_nome = basename($msg['image']['filename'] ?? $msg['image']['caption'] ?? 'imagem.jpg');
        $texto = $msg['image']['caption'] ?? '[imagem recebida]';
        break;

    case 'audio':
        $media_id = $msg['audio']['id'] ?? null;
        $media_nome = 'audio.ogg';
        $texto = '[áudio recebido]';
        break;

    case 'video':
        $media_id = $msg['video']['id'] ?? null;
        $media_nome = basename($msg['video']['filename'] ?? 'video.mp4');
        $texto = '[vídeo recebido]';
        break;

    case 'document':
        $media_id = $msg['document']['id'] ?? null;
        $media_nome = basename($msg['document']['filename'] ?? 'documento');
        $texto = '[documento recebido]';
        break;

    default:
        $texto = "[{$type} recebido]";
        break;
}

if (empty($texto)) exit;

// ======================================================
// 💬 Inserção/atualização da conversa
// ======================================================
$idconversa = 0;

// 📛 Captura nome real do contato (caso exista no payload)
$nome_contato = '';
if (!empty($value['contacts'][0]['profile']['name'])) {
    $nome_contato = trim($value['contacts'][0]['profile']['name']);
} else {
    // fallback genérico se o nome não vier
    $nome_contato = "Aguardando cadastros";
}


$sql = "SELECT id FROM conversas WHERE contato = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $from_sem_55);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $idconversa = $row['id'];
    $upd = $conn->prepare("UPDATE conversas SET mensagem = ?, meunumero = ?, criado_em = NOW() WHERE id = ?");
    $upd->bind_param("ssi", $texto, $meu_sem_55, $idconversa);
    $upd->execute();
} else {
    $ins = $conn->prepare("
        INSERT INTO conversas (contato, meunumero, nome, mensagem, criado_em, statusconversa)
        VALUES (?, ?, ?, ?, NOW(), 'Ativa')
    ");
    $ins->bind_param("ssss", $from_sem_55, $meu_sem_55, $nome_contato, $texto);
    $ins->execute();
    $idconversa = $ins->insert_id;
}

// ======================================================
// 💾 Insere mensagem (evita duplicação)
// ======================================================
$checkMsg = $conn->prepare("SELECT idmens FROM mensagens WHERE mid = ?");
$checkMsg->bind_param("s", $wamid);
$checkMsg->execute();
$resCheck = $checkMsg->get_result();

if ($resCheck->num_rows === 0) {
    $insMsg = $conn->prepare("
        INSERT INTO mensagens (idconversa, contato, mensagem, mid, criado_em, origem, media_id, media_nome, media_url)
        VALUES (?, ?, ?, ?, NOW(), 'recebida', ?, ?, ?)
    ");
    $insMsg->bind_param("issssss", $idconversa, $from_sem_55, $texto, $wamid, $media_id, $media_nome, $media_url);
    $insMsg->execute();
}

// ======================================================
// 🔎 Verifica se é aluno cadastrado
// ======================================================
$from_normalizado = preg_replace('/\D/', '', $from_full);

$sql = "SELECT idaluno, nomealuno, fone 
        FROM tabaluno 
        WHERE REPLACE(REPLACE(REPLACE(fone, ' ', ''), '-', ''), '+', '') LIKE ?";
$param = '%' . $from_normalizado . '%';
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $param);
$stmt->execute();
$res = $stmt->get_result();

file_put_contents(__DIR__ . '/logs/sql_debug.txt',
    "Número recebido: $from_normalizado\nSQL retornou: " . $res->num_rows . " linhas\n\n",
    FILE_APPEND);

// ======================================================
// 📤 Responde conforme o resultado
// ======================================================
if ($res->num_rows > 0) {
    $aluno = $res->fetch_assoc();
    $nome = $aluno['nomealuno'];
    enviarMenuAluno($from_full, $nome);
    file_put_contents(__DIR__ . '/logs/webhook_sent.txt',
        date('Y-m-d H:i:s') . " - Enviado menu automático para aluno $nome ($from_full)\n",
        FILE_APPEND);
} else {
    enviarMsgTexto($from_full, "👋 Olá! Não encontramos seu cadastro.\nPor favor, envie seu *nome completo* para iniciarmos o atendimento.");
}

// ======================================================
// 🔧 Funções auxiliares
// ======================================================
function normalizarNumero($num) {
    $num = preg_replace('/\D/', '', $num);
    if (strlen($num) == 13) return $num;       // já tem DDI
    if (strlen($num) == 11) return "55".$num;  // adiciona DDI
    return $num;
}

function enviarMsgTexto($to, $msg) {
    $token =  'EAASuqzN6Ji0BPjcW1soy95iqRzZCsaXuMpZARfx0trmdr0tgFjbDCzUwCtIxxSdEkeG21MAUoZCp65kUoq9A4iQEekZAERMZB39rZCZAYkxcKHy6dc37P4vJO6PLkNoZCEwonUtPXKee4mmPd4bc8cMnIyfwrRqk5NZALEBsbAZBPFyzc5J7Xht4eelsYCd1BqXuRUqkVrJ9DDIZBJa4xbzs3ukBaBnMnVESLQYAZB29QY7mDXknZByj3NYwcx09i4QZDZD';
    $phone_id = '840598429138758';

    $payload = [
        "messaging_product" => "whatsapp",
        "to" => $to,
        "type" => "text",
        "text" => ["body" => $msg]
    ];

    enviarRequisicao($payload, $token, $phone_id);
}

function enviarMenuAluno($to, $nome) {
    $token = 'EAASuqzN6Ji0BPjcW1soy95iqRzZCsaXuMpZARfx0trmdr0tgFjbDCzUwCtIxxSdEkeG21MAUoZCp65kUoq9A4iQEekZAERMZB39rZCZAYkxcKHy6dc37P4vJO6PLkNoZCEwonUtPXKee4mmPd4bc8cMnIyfwrRqk5NZALEBsbAZBPFyzc5J7Xht4eelsYCd1BqXuRUqkVrJ9DDIZBJa4xbzs3ukBaBnMnVESLQYAZB29QY7mDXknZByj3NYwcx09i4QZDZD';
    $phone_id = '840598429138758';

    $payload = [
        "messaging_product" => "whatsapp",
        "to" => $to,
        "type" => "text",
        "text" => [
            "body" => "Olá, *$nome*! 👋\nSeja bem-vindo ao atendimento automático do Instituto Bruno Gaspar.\n\nDigite uma das opções abaixo:\n\n💰 *Financeiro*\n📝 *Notas*\n📄 *Declarações*\n💬 *Atendente*"
        ]
    ];

    enviarRequisicao($payload, $token, $phone_id);
}

function enviarRequisicao($payload, $token, $phone_id) {
    $url = "https://graph.facebook.com/v24.0/$phone_id/messages";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer $token",
            "Content-Type: application/json"
        ],
        CURLOPT_POSTFIELDS => json_encode($payload)
    ]);

    $res   = curl_exec($ch);
    $info  = curl_getinfo($ch);
    $error = curl_error($ch);
    curl_close($ch);

    file_put_contents(__DIR__ . '/logs/webhook_response.txt',
        date('Y-m-d H:i:s') .
        "\nURL: $url" .
        "\nHTTP: " . ($info['http_code'] ?? 'N/A') .
        "\nPayload:\n" . json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) .
        "\nResposta:\n" . ($res ?: '[sem resposta]') .
        "\nErro cURL:\n" . ($error ?: '[nenhum]') .
        "\n------------------------------------------------------------\n",
        FILE_APPEND);
}

// ======================================================
// Finaliza a resposta HTTP
// ======================================================
http_response_code(200);
echo json_encode(['status' => 'ok']);
?>
