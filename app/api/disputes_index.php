
<?php
require_admin();
$rows = db()->query("SELECT d.id,d.order_id,d.opened_by,d.status,d.created_at,u.name as opener FROM disputes d JOIN users u ON u.id=d.opened_by ORDER BY d.id DESC")->fetchAll(PDO::FETCH_ASSOC);
json_response(['items'=>$rows]);
