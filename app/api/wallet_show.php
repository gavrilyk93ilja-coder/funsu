<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$pdo = db();
$stmt = $pdo->prepare("SELECT balance_available,balance_escrow,currency FROM wallets WHERE user_id=?"); $stmt->execute([$uid]); $w = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt = $pdo->prepare("SELECT id,type,amount,status,created_at FROM transactions WHERE user_id=? ORDER BY id DESC LIMIT 100"); $stmt->execute([$uid]); $tx = $stmt->fetchAll(PDO::FETCH_ASSOC);
json_response(['wallet'=>$w,'transactions'=>$tx]);
