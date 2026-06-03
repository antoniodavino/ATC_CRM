<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simula chiamata Ollama con il prompt reale
$systemPrompt = "Sei l'assistente digitale del portale di Comune di Demo. Rispondi solo in italiano.";

$payload = json_encode([
    'model'    => 'mistral:latest',
    'messages' => [
        ['role' => 'system', 'content' => $systemPrompt],
        ['role' => 'user',   'content' => 'ciao'],
    ],
    'stream'  => false,
    'options' => ['temperature' => 0.1, 'num_ctx' => 4096, 'num_predict' => 300],
]);

echo "Payload size: " . strlen($payload) . " bytes\n";
echo "Calling Ollama...\n";

$ch = curl_init('http://127.0.0.1:11434/api/chat');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 150,
    CURLOPT_CONNECTTIMEOUT => 10,
]);
$raw      = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

echo "HTTP code: $httpCode\n";
echo "Curl error: $curlErr\n";
echo "Raw length: " . strlen((string)$raw) . "\n";

if ($raw) {
    $data = json_decode($raw, true);
    echo "Reply: " . ($data['message']['content'] ?? 'N/A') . "\n";
    if (isset($data['error'])) echo "Ollama error: " . $data['error'] . "\n";
}
