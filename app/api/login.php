<?php
$input = $_POST;
$email = $input['email'] ?? '';
$pass = $input['password'] ?? '';
$pdo = db();
$stmt = $pdo->prepare("SELECT id,password_hash,role,name FROM users WHERE email=?");
$stmt->execute([$email]); $row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row || !password_verify($pass, $row['password_hash'])) { header('Location: /register?error=login'); exit; }
$_SESSION['uid']=(int)$row['id']; $_SESSION['role']=$row['role']; $_SESSION['name']=$row['name'];
header('Location: /account'); exit;
