<?php
require 'session_config.php';
require 'connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare(
            'SELECT id FROM users WHERE username = ?'
        );
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- HEADER -->
  <header class="site-header">
    <h1 class="logo">Student Learning Resource Platform</h1>
    <p class="tagline">Learn. Practice. Grow.</p>
  </header>

  <!-- NAVIGATION -->
  <nav class="site-nav">
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add Resource</a></li>
      <li><a href="index.php#about">About</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><span class="nav-user">Hello, <?= htmlspecialchars($_SESSION['username']) ?></span></li>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="layout">
    <div class="main-content">
      <section class="welcome account-box">
        <h2>Register</h2>

        <?php if ($error): ?>
          <ul class="errors">
            <li><?= htmlspecialchars($error) ?></li>
          </ul>
        <?php endif; ?>

        <form method="post" class="account-form">
          <p>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username" placeholder="Username">
          </p>

          <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" placeholder="Password">
          </p>

          <button type="submit">Register</button>
          <a href="login.php" class="form-link">Already have an account? Login</a>
        </form>
      </section>
    </div>
  </main>

  <!-- FOOTER -->
  <footer class="site-footer">
    <p>Made for learning purposes.</p>
  </footer>

</body>
</html>
