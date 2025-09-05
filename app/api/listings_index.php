<?php
$q = '%' . trim($_GET['q'] ?? '') . '%';
$rows = db()->prepare("SELECT l.id,l.title,l.price,l.currency,l.seller_id,u.name as seller_name FROM listings l JOIN users u ON u.id=l.seller_id WHERE l.title LIKE ? AND l.status='active' ORDER BY l.id DESC LIMIT 200");
$rows->execute([$q]);
json_response(['items'=>$rows->fetchAll(PDO::FETCH_ASSOC)]);
