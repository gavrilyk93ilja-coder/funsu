<?php
$input = $_POST;
$email = trim($input['email'] ?? '');
$pass = $input['password'] ?? '';
$name = trim($input['name'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { header('Location: /register?error=invalid_email'); exit; }
if (strlen($pass) < 6) { header('Location: /register?error=weak_password'); exit; }
if ($name === '') $name = explode('@', $email)[0];
$pdo = db();
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=?"); $stmt->execute([$email]); if ($stmt->fetch()){ header('Location: /register?error=exists'); exit; }
$hash = password_hash($pass, PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (email,password_hash,name,role,created_at) VALUES (?,?,?,?,?)")->execute([$email,$hash,$name,'buyer',now()]);
$uid = (int)$pdo->lastInsertId();
$pdo->prepare("INSERT INTO wallets (user_id,balance_available,balance_escrow,currency) VALUES (?,?,?,?)")->execute([$uid,0,0,'USD']);
$_SESSION['uid']=$uid; $_SESSION['role']='buyer'; $_SESSION['name']=$name;
header('Location: /account');
exit;
