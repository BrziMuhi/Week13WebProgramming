<?php
require __DIR__ . '/../../vendor/autoload.php';

header('Content-Type: application/json');
$code = $_GET['code'] ?? 'BIH';
if (!in_array($code, ['BIH','JPN','BRA','KEN','ITA','CAN'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country code.']);
    exit;
}

try {
    $url = "https://api.worldbank.org/v2/country/$code?format=json";
    $context = stream_context_create(['http' => ['timeout' => 8]]);
    $body = @file_get_contents($url, false, $context);
    if ($body === false) {
        throw new RuntimeException();
    }
    $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    echo json_encode(App\Country::summarize($data));
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => 'Country data unavailable. Please try again.']);
}
