<?php
$host = "localhost";
$user = "np03cy4a240072";
$pass = "MeC8vqjDmM"; // Default XAMPP password is empty
$dbname = "np03cy4a240072";


try {
    // 1. Connect to MySQL Server (Note: We do NOT specify dbname here yet)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 3. Switch to the database
    $pdo->exec("USE $dbname");

    // 4. Create Table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS studentss (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        course VARCHAR(100) NOT NULL
    )";
    $pdo->exec($sql);

    // 5. Insert Sample Data (Only if table is empty)
    // We check the count of rows first
    $stmt = $pdo->query("SELECT COUNT(*) FROM studentss");
    $rowCount = $stmt->fetchColumn();

    if ($rowCount == 0) {
        $insertSql = "INSERT INTO studentss (name, email, course) VALUES 
            ('John Doe', 'john@example.com', 'Computer Science'),
            ('Jane Smith', 'jane@test.com', 'Graphic Design'),
            ('Alice Brown', 'alice@school.com', 'Business Administration'),
            ('Bob White', 'bob@test.com', 'Marketing'),
            ('Charlie Green', 'charlie@example.com', 'Engineering')";
        $pdo->exec($insertSql);
    }

} catch (PDOException $e) {
    // If something goes wrong, stop and show error
    die("Database Error: " . $e->getMessage());
}
?>