
<?php
require_admin();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$name = trim($input['name'] ?? ''); $commission = (float)($input['commission_percent'] ?? 5); $limit = (int)($input['listing_limit'] ?? 10);
if ($name==='') json_response(['error'=>'invalid_input'],422);
db()->prepare("INSERT INTO tariffs (name,commission_percent,listing_limit,created_at) VALUES (?,?,?,?)")->execute([$name,$commission,$limit, now()]);
json_response(['ok'=>true]);
