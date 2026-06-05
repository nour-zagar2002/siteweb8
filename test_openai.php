<?php
// Test script for OpenAI API connection
require __DIR__ . '/vendor/autoload.php';

use OpenAI\Client;

echo "Testing OpenAI connection...\n\n";
echo "API Key: " . (getenv('OPENAI_API_KEY') ? substr(getenv('OPENAI_API_KEY'), 0, 15) . "..." : "NOT SET") . "\n";

try {
    $configPath = __DIR__ . '/config';
    $app = require_once __DIR__ . '/vendor/orchestra/testbench-core/laravel/bootstrap/app.php';
} catch (\Throwable $e) {
    // Just test raw
}

// Direct test with curl
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => 'https://api.openai.com/v1/chat/completions',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . getenv('OPENAI_API_KEY'),
        'Content-Type: application/json',
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'model' => 'gpt-4o-mini',
        'messages' => [
            ['role' => 'system', 'content' => "Tu es l'assistant IA d'ISIMG QRBooks. Reponds en francais."],
            ['role' => 'user', 'content' => 'Bonjour, comment vas-tu?'],
        ],
        'max_tokens' => 50,
    ]),
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_TIMEOUT => 30,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "cURL Error: " . ($error ?: 'None') . "\n";

if ($response) {
    $data = json_decode($response, true);
    if (isset($data['choices'][0]['message']['content'])) {
        echo "SUCCESS! Response: " . $data['choices'][0]['message']['content'] . "\n";
    } elseif (isset($data['error']['message'])) {
        echo "API Error: " . $data['error']['message'] . "\n";
    } else {
        echo "Raw response: " . substr($response, 0, 500) . "\n";
    }
} else {
    echo "No response received!\n";
}