<?php
// Run ONCE from terminal: php database/create_demo_users.php
// Never expose demo passwords on a public deployment.
require_once __DIR__.'/../includes/db.php';
$accounts = [
['Admin', 'Demo', 'admin@confhub.test', 'Admin123!', 'admin'],
['Student', 'Demo', 'student@confhub.test', 'Student123!', 'user'],
];
foreach ($accounts as [$first, $last, $email, $password, $role]) {
    $stmt = db()->prepare('INSERT INTO users(first_name,last_name,email,password_hash,role)
        VALUES(?,?,?,?,?)
        ON DUPLICATE KEY UPDATE first_name=VALUES(first_name),last_name=VALUES(last_name),password_hash=VALUES(password_hash),role=VALUES(role)');
    $stmt->execute([$first, $last, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
    echo "Test account ready: $email ($role)\n";
}
