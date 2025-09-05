
<?php
require_admin();
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = (int)($_GET['id'] ?? 0);
$name = trim($input['name'] ?? '');
$driver = trim($input['driver'] ?? '');
$config = $input['config'] ?? '';
$enabled = !empty($input['enabled']) ? 1 : 0;
if ($id<=0 || $name==='' || $driver==='') json_response(['error'=>'invalid_input'],422);
db()->prepare("UPDATE payment_providers SET name=?,driver=?,config_json=?,enabled=? WHERE id=?")
    ->execute([$name,$driver,json_encode($config, JSON_UNESCAPED_UNICODE),$enabled,$id]);
json_response(['ok'=>true]);
