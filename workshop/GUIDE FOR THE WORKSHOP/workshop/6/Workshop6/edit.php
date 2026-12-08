<?php
include 'db.php';

// 1. Get the existing data to display in the form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 2. Handle the update when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    // SECURITY: Using Prepared Statements for UPDATE
    $sql = "UPDATE studentss SET name=?, email=?, course=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $course, $id])) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 400px; margin-top: 20px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { padding: 10px 15px; background-color: #ffc107; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Edit Student</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">
        
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
        
        <label>Course:</label>
        <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required>
        
        <button type="submit">Update Student</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>