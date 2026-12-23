<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/blade.php';

$error = '';
$typedUsername = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typedUsername = trim($_POST['username'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$typedUsername]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

echo $blade->run('login', [
    'error' => $error,
    'typedUsername' => $typedUsername,
]);