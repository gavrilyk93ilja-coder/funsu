<?php
$uid = user_id() ?: null;
if (!$uid) json_response(['error'=>'unauthenticated'],401);
$amount = (float)($_POST['amount'] ?? 0);
$pdo = db();
if ($amount <= 0) json_response(['error'=>'invalid_amount'],422);
$stmt = $pdo->prepare("SELECT balance_available FROM wallets WHERE user_id=?"); $stmt->execute([$uid]); $bal = (float)$stmt->fetchColumn();
if ($bal < $amount) json_response(['error'=>'insufficient_funds'],402);
// check payout info
$stmt = $pdo->prepare("SELECT provider,details FROM payout_info WHERE user_id=?"); $stmt->execute([$uid]); $p = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$p) json_response(['error'=>'no_payout_info'],400);
// create withdraw request: deduct balance and create transaction pending
$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE wallets SET balance_available = balance_available - ? WHERE user_id=?")->execute([$amount,$uid]);
    $pdo->prepare("INSERT INTO transactions (user_id,type,amount,status,created_at) VALUES (?,?,?,?,?)")->execute([$uid,'withdraw_request',$amount,'pending',now()]);
    // log the payout request for admin/manual processing
    $log = json_encode(['user_id'=>$uid,'amount'=>$amount,'provider'=>$p['provider'],'details'=>$p['details'],'time'=>now()]);
    file_put_contents(__DIR__ . '/../../storage/payouts.log', date('c') . ' ' . $log . "\n", FILE_APPEND);
    $pdo->commit(); json_response(['ok'=>true,'message'=>'withdrawal_requested']);
} catch (Throwable $e) { $pdo->rollBack(); json_response(['error'=>'withdraw_failed','details'=>$e->getMessage()],500); }
