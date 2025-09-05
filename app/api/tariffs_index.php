
<?php
require_admin();
$rows = db()->query("SELECT * FROM tariffs ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
json_response(['items'=>$rows]);
