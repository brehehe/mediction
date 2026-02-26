<?php
$apiKey = getenv('GEMINI_API_KEY');
if (!$apiKey) {
    // Try to load from .env
    $env = file_get_contents('/var/www/html/mediction/rahmie.mediction.id/.env');
    preg_match('/GEMINI_API_KEY=(.*)/', $env, $matches);
    $apiKey = trim($matches[1] ?? '');
}

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . $apiKey;
$data = ['contents' => [['parts' => [['text' => 'Hello']]]]];
$options = [
    'http' => [
        'header'  => "Content-Type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
        'ignore_errors' => true,
    ],
];
$context  = stream_context_create($options);
$result = file_get_contents($url, false, $context);
echo $result;
