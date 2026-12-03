<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
http_response_code(200);
echo json_encode([
  'status' => 'ok',
  'mode' => 'privacy-safe-demo',
  'message' => 'This endpoint does not read, return, or store visitor IP addresses.'
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
