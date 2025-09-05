
<?php
require_admin();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$code = strtoupper(trim($input['code'] ?? '')); $rate = (float)($input['rate_to_usd'] ?? 0);
if ($code==='' || $rate<=0) json_response(['error'=>'invalid_input'],422);
db()->prepare("INSERT OR REPLACE INTO currency_rates (code, rate_to_usd) VALUES (?,?)")->execute([$code,$rate]);
json_response(['ok'=>true]);
