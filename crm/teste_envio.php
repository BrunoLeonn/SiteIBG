<?php
$token = 'EAASuqzN6Ji0BPjcW1soy95iqRzZCsaXuMpZARfx0trmdr0tgFjbDCzUwCtIxxSdEkeG21MAUoZCp65kUoq9A4iQEekZAERMZB39rZCZAYkxcKHy6dc37P4vJO6PLkNoZCEwonUtPXKee4mmPd4bc8cMnIyfwrRqk5NZALEBsbAZBPFyzc5J7Xht4eelsYCd1BqXuRUqkVrJ9DDIZBJa4xbzs3ukBaBnMnVESLQYAZB29QY7mDXknZByj3NYwcx09i4QZDZD';
$phone_id = '115133381677961';
$numero = '5548991952333'; // número real de teste

$payload = [
    "messaging_product" => "whatsapp",
    "to" => $numero,
    "type" => "text",
    "text" => ["body" => "Teste direto do servidor"]
];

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
$res = curl_exec($ch);
echo "HTTP Code: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . "\n\n";
echo $res;
curl_close($ch);
