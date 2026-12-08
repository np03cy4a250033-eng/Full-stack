<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light-mode';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <style>
        body {
            padding: 20px;
            font-family: sans-serif;
        }

        .light-mode {
            background-color: white;
            color: black;
        }

        .dark-mode {
            background-color: #333;
            color: white;
        }

        .nav a {
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }

        .light-mode .nav a {
            color: blue;
        }

        .dark-mode .nav a {
            color: cyan;
        }
    </style>
</head>

<body class="<?php echo $theme; ?>">

    <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
    <p>Current Theme: <strong><?php echo $theme; ?></strong></p>

    <div class="nav">
        <a href="preference.php">Change Theme Settings</a>
        <a href="logout.php">Logout</a>
    </div>

</body>

</html>