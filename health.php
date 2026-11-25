<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
http_response_code(200);

echo json_encode([
    'status' => 'ok',
    'service' => 'portfolio',
    'timestamp' => gmdate('Y-m-d\TH:i:s\Z'),
]);
