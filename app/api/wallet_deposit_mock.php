<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$amount = (float)($_POST['amount'] ?? 0);
if ($amount <= 0) json_response(['error'=>'invalid_amount'],422);
$pdo = db(); $pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE wallets SET balance_available = balance_available + ? WHERE user_id=?")->execute([$amount,$uid]);
    $pdo->prepare("INSERT INTO transactions (user_id,type,amount,status,created_at) VALUES (?,?,?,?,?)")->execute([$uid,'deposit_mock',$amount,'completed',now()]);
    $pdo->commit(); json_response(['ok'=>true]);
} catch (Throwable $e) { $pdo->rollBack(); json_response(['error'=>'deposit_failed','details'=>$e->getMessage()],500); }
