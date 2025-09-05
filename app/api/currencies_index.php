
<?php
require_admin();
$rows = db()->query("SELECT * FROM currency_rates ORDER BY code")->fetchAll(PDO::FETCH_ASSOC);
json_response(['items'=>$rows]);
