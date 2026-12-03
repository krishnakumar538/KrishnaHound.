<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
http_response_code(405);
header('Allow: GET');
echo json_encode([
  'status' => 'disabled',
  'message' => 'Webhook receiving is intentionally disabled in KrishnaHound. No visitor data is accepted or forwarded.'
], JSON_PRETTY_PRINT);
