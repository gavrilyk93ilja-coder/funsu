
<?php
// Admin login for API (JSON)
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$email = $input['email'] ?? '';
$pass = $input['password'] ?? '';
$pdo = db();
$stmt = $pdo->prepare("SELECT id,password_hash,role,name FROM users WHERE email=?");
$stmt->execute([$email]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row || !password_verify($pass, $row['password_hash']) || $row['role']!=='admin') {
    json_response(['error'=>'invalid_credentials'],401);
}
$_SESSION['uid']=(int)$row['id']; $_SESSION['role']=$row['role']; $_SESSION['name']=$row['name'];
json_response(['ok'=>true,'name'=>$row['name']]);
