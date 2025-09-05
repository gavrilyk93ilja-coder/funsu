<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$pdo = db();
$stmt = $pdo->prepare("SELECT provider,details,updated_at FROM payout_info WHERE user_id=?"); $stmt->execute([$uid]); $r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) json_response(['item'=>null]);
json_response(['item'=>$r]);
