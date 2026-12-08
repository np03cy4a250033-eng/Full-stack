<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_theme = $_POST['theme_selection'];

    setcookie('theme', $selected_theme, time() + (86400 * 30), "/");

    header("Location: dashboard.php");
    exit();
}

$current_theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light-mode';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Preferences</title>
    <style>
        body.dark-mode {
            background-color: #333;
            color: white;
        }

        body.light-mode {
            background-color: white;
            color: black;
        }
    </style>
</head>

<body class="<?php echo $current_theme; ?>">

    <h2>Select Your Theme</h2>

    <form method="post" action="">
        <label>
            <input type="radio" name="theme_selection" value="light-mode" <?php if ($current_theme == 'light-mode')
                echo 'checked'; ?>>
            Light Mode
        </label><br>
        <label>
            <input type="radio" name="theme_selection" value="dark-mode" <?php if ($current_theme == 'dark-mode')
                echo 'checked'; ?>>
            Dark Mode
        </label><br><br>
        <button type="submit">Save Preference</button>
    </form>

    <br>
    <a href="dashboard.php">Back to Dashboard</a>

</body>

</html>