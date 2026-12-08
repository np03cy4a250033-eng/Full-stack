<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    // SECURITY: Using Prepared Statements for INSERT
    $sql = "INSERT INTO studentss (name, email, course) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$name, $email, $course])) {
        header("Location: index.php"); // Redirect to main page
        exit();
    } else {
        echo "Error adding record.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 400px; margin-top: 20px; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Add New Student</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required>
        
        <label>Email:</label>
        <input type="email" name="email" required>
        
        <label>Course:</label>
        <input type="text" name="course" required>
        
        <button type="submit">Save Student</button>
        <a href="index.php">Cancel</a>
    </form>
</body>
</html>