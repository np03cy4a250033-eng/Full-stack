<?php
require '../../week 5/tutorial/auth_check.php'; // sends logged out users to login
require 'connect.php';

$name = '';
$price = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    // changes made for the workshop 4 12-74
   if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter a name of up to 100 characters.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Enter a price of 0 or more.';
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($error === '' && $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $error = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if ($error === '' && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $error = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if ($error === '') {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO Products (ProductName, Price, ProductImage)
                 VALUES (?, ?, ?)'
            );
            $stmt->execute([$name, $price, $thumbnailFile]);
            header('Location: products.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $error = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="utf-8">
    <title>Add product</title>
</head>
<body>
    <h1>Add product</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <p>Name: <input type="text" name="name"
            value="<?= htmlspecialchars($name) ?>"></p>
        <p>Price: <input type="text" name="price"
            value="<?= htmlspecialchars($price) ?>"></p>
            <!-- changed line for the workshop 4 64-68 -->
      <p>
            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
            <input type="file" id="file" name="file"
                   accept="image/jpeg,image/png,image/webp">
        </p>
        <button type="submit">Add</button>
    </form>
    <p><a href="products.php">Back to products</a></p>
</body>
</html>