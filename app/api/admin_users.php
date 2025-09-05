
<?php
require_admin();
$rows = db()->query("SELECT id,email,name,role,created_at FROM users ORDER BY id DESC LIMIT 500")->fetchAll(PDO::FETCH_ASSOC);
json_response(['items'=>$rows]);
