<?php
$servername = "localhost";
$username = "np03cy4a240072";
$password = "MeC8vqjDmM";
$dbname = "np03cy4a240072";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>