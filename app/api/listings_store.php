<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$input = $_POST;
$title = trim($input['title'] ?? ''); $price = (float)($input['price'] ?? 0);
$currency = trim($input['currency'] ?? 'USD');
if ($title === '' || $price <= 0) json_response(['error'=>'invalid_input'],422);
$pdo = db(); $pdo->prepare("INSERT INTO listings (seller_id,title,description,price,currency,status,created_at) VALUES (?,?,?,?,?,'active',?)")
    ->execute([$uid,$title,trim($input['description'] ?? ''),$price,$currency,now()]);
json_response(['ok'=>true,'id'=>(int)$pdo->lastInsertId()]);
