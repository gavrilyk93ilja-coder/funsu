<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$input = $_POST;
$provider = trim($input['provider'] ?? '');
$details = trim($input['details'] ?? '');
if ($provider === '' || $details === '') json_response(['error'=>'invalid_input'],422);
$pdo = db();
$pdo->prepare("INSERT INTO payout_info (user_id,provider,details,updated_at) VALUES (?,?,?,?) ON CONFLICT(user_id) DO UPDATE SET provider=excluded.provider, details=excluded.details, updated_at=excluded.updated_at")
    ->execute([$uid,$provider,$details,now()]);
json_response(['ok'=>true]);
