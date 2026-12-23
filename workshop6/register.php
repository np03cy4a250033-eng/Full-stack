<?php
require 'session_config.php';
require 'connect.php';
require __DIR__ . '/blade.php';

$error = '';
$typedUsername = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typedUsername = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($typedUsername === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$typedUsername]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$typedUsername, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

echo $blade->run('register', [
    'error' => $error,
    'typedUsername' => $typedUsername,
]);
