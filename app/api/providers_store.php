
<?php
require_admin();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$name = trim($input['name'] ?? '');
$driver = trim($input['driver'] ?? '');
$config = $input['config'] ?? '';
$enabled = !empty($input['enabled']) ? 1 : 0;
if ($name==='' || $driver==='') json_response(['error'=>'invalid_input'],422);
$pdo = db();
$pdo->prepare("INSERT INTO payment_providers (name,driver,config_json,enabled,created_at) VALUES (?,?,?,?,?)")
    ->execute([$name,$driver,json_encode($config, JSON_UNESCAPED_UNICODE),$enabled, now()]);
json_response(['ok'=>true,'id'=> (int)db()->lastInsertId()]);
