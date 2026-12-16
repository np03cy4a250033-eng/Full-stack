<?php
if (PHP_SAPI === 'cli-server') {
    
    $host = '127.0.0.1;port=3307';
} else {
    
    $host = 'localhost';
}

$db = 'user';
$user = 'username';
$pass = 'db_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";