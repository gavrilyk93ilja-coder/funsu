
<?php
require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT id,name,driver,config_json,enabled,created_at FROM payment_providers WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) json_response(['error'=>'not_found'],404);
$r['config_json'] = json_decode($r['config_json'] ?: 'null', true);
json_response(['item'=>$r]);
