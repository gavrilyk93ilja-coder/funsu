
<?php
require_admin();
$r = db()->query("SELECT (SELECT COUNT(*) FROM users) as users, (SELECT COUNT(*) FROM listings) as listings, (SELECT COUNT(*) FROM orders) as orders")->fetch(PDO::FETCH_ASSOC);
json_response($r);
