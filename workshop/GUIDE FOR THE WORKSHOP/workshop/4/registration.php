<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // VALIDATION
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: index.php?error=All fields are required");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?error=Invalid email format");
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: index.php?error=Passwords do not match");
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: index.php?error=Password must be at least 6 characters");
        exit();
    }

    // JSON FILE
    $file = "users.json";
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $json_data = file_get_contents($file);
    $users = json_decode($json_data, true);
    if ($users === null) $users = [];

    // Check for duplicate email
    foreach ($users as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            header("Location: index.php?error=Email already registered");
            exit();
        }
    }

    // HASH PASSWORD
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $new_user = [
        "name" => $name,
        "email" => $email,
        "password" => $hashed_password
    ];

    $users[] = $new_user;

    if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
        header("Location: index.php?error=Failed to write to JSON file");
        exit();
    }

    // SUCCESS
    header("Location: index.php?success=1");
    exit();
}
?>
