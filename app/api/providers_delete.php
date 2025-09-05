
<?php
require_admin();
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) json_response(['error'=>'invalid_input'],422);
db()->prepare("DELETE FROM payment_providers WHERE id=?")->execute([$id]);
json_response(['ok'=>true]);
