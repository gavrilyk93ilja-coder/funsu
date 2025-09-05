<?php require __DIR__ . '/../app/bootstrap.php'; $pdo=db(); $sql = file_get_contents(__DIR__ . '/schema_full.sql'); $pdo->exec($sql); // set admin password
$hash = password_hash('adminpass', PASSWORD_DEFAULT); $pdo->prepare("UPDATE users SET password_hash=? WHERE email='admin@example.com'")->execute([$hash]);
echo "<pre>Installed. Admin: admin@example.com / adminpass\nDB: " . htmlspecialchars(DB_PATH) . "</pre>"; ?>
