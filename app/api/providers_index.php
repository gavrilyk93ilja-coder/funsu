
<?php
require_admin();
$rows = db()->query("SELECT id,name,driver,config_json,enabled,created_at FROM payment_providers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
json_response(['items'=>$rows]);
