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
    'SELECT ResourceID, ResourceTitle, Description, Category, CourseID, ThumbnailFile
     FROM WS3_Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['ResourceTitle'];
$description = $resource['Description'];
$category = $resource['Category'];
$courseId = (int) $resource['CourseID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must be 150 characters or fewer.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if ($category === '' || mb_strlen($category) > 50) {
        $errors[] = 'Category is required and must be 50 characters or fewer.';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM WS3_Course WHERE CourseID = :id'
        );
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE WS3_Resource
                 SET ResourceTitle = :title, Description = :description, Category = :category,
                     CourseID = :course, ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title'       => $title,
                'description' => $description,
                'category'    => $category,
                'course'      => $courseId,
                'thumbnail'   => $thumbnailFile, // NULL = keep the current image
                'id'          => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$courses = $pdo->query(
    'SELECT CourseID, CourseTitle FROM WS3_Course
     ORDER BY CourseTitle'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Resource - Student Learning Resource Platform</title>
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
        <h2>Edit Resource</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <p>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title"
                   value="<?= htmlspecialchars($title) ?>">
          </p>

          <p>
            <label for="course_id">Course</label><br>
            <select id="course_id" name="course_id">
              <option value="">-- Choose a course --</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= (int) $c['CourseID'] ?>"
                  <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                  <?= htmlspecialchars($c['CourseTitle']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </p>

          <p>
            <label for="category">Category</label><br>
            <input type="text" id="category" name="category"
                   value="<?= htmlspecialchars($category) ?>">
          </p>

          <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>
          </p>

          <p>
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
          </p>

          <button type="submit">Save changes</button>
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