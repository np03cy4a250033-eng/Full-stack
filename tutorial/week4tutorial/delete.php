<?php
require 'connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: products.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // workshop 4 changes made  14-31
     $stmt = $pdo->prepare(
            'SELECT ProductImage FROM Products WHERE ProductID = ?'
        );
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        $del = $pdo->prepare(
            'DELETE FROM Products WHERE ProductID = ?'
        );
        $del->execute([$id]);

        if (!empty($product['ProductImage'])) {
            $path = __DIR__ . '/uploads/'
                . basename($product['ProductImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }
        header('Location: products.php');
        exit;
    } catch (PDOException $e) {
        $error = 'This product cannot be deleted. It may be in an order.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="utf-8">
    <title>Delete product</title>
</head>
<body>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to delete this product?</p>
    <form method="post">
        <button type="submit">Yes, delete</button>
        <a href="products.php">Cancel</a>
    </form>
</body>
</html>