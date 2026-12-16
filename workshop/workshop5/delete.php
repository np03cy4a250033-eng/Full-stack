<?php
require 'auth_check.php'; // sends logged out users to login
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, ResourceTitle, ThumbnailFile FROM WS3_Resource
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM WS3_Resource WHERE ResourceID = :id'
        );
        $del->execute(['id' => $id]);

        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/'
                . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Delete Resource - Student Learning Resource Platform</title>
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
      <section class="welcome">
        <h2>Delete Resource</h2>

        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
           <strong><?= htmlspecialchars($resource['ResourceTitle']) ?></strong>?</p>

        <form method="post">
          <button type="submit">Yes, delete</button>
          <a href="index.php">Cancel</a>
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