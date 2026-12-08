<?php
// ==========================================
// SECTION 1: CUSTOM FUNCTIONS
// ==========================================

function formatName($name) {
    // Convert to Title Case
    return ucwords(strtolower(trim($name)));
}

function validateEmail($email) {
    // Validate email format
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return strtolower(trim($email));
    }
    return false;
}

function cleanSkills($string) {
    // Explode, trim, and filter empty values
    $skillsArray = explode(',', $string);
    $cleanedSkills = array_map('trim', $skillsArray);
    return array_filter($cleanedSkills);
}

function saveStudent($name, $email, $skillsArray) {
    // FIX: Use __DIR__ to get the absolute path to the file
    $file = __DIR__ . DIRECTORY_SEPARATOR . 'students.txt';
    
    $data = [
        'name' => $name,
        'email' => $email,
        'skills' => $skillsArray
    ];
    
    // Encode to JSON and append to file
    $jsonEntry = json_encode($data) . PHP_EOL;
    
    // Try to write. If it fails, check permissions.
    if (file_put_contents($file, $jsonEntry, FILE_APPEND | LOCK_EX) === false) {
        throw new Exception("Unable to write to file at: $file. Check folder permissions.");
    }
    return true;
}

function uploadPortfolioFile($file) {
    // FIX: Use __DIR__ for absolute path to uploads folder
    $targetDir = __DIR__ . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
    
    // Auto-create directory if it doesn't exist
    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0777, true)) {
            throw new Exception("Failed to create 'uploads' directory. Check permissions.");
        }
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("File upload error code: " . $file['error']);
    }

    // Max 2MB
    if ($file['size'] > 2097152) {
        throw new Exception("File is too large. Max size is 2MB.");
    }

    // Allowed types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($fileExt, $allowedTypes)) {
        throw new Exception("Invalid file type. Only JPG, PNG, and PDF allowed.");
    }

    // Rename file
    $cleanFileName = preg_replace("/[^a-zA-Z0-9.]/", "", basename($file['name']));
    $newFileName = time() . "_" . $cleanFileName;
    $targetFilePath = $targetDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return "File uploaded successfully: " . $newFileName;
    } else {
        throw new Exception("Failed to move uploaded file.");
    }
}

// ==========================================
// SECTION 2: LOGIC & ROUTING
// ==========================================

$page = $_GET['page'] ?? 'home'; // Default to home
$message = "";
$msgType = "";

// Handle Form Submissions based on the current page
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // --- Logic for Adding Student ---
    if ($page == 'add') {
        try {
            $rawName = $_POST['name'] ?? '';
            $rawEmail = $_POST['email'] ?? '';
            $rawSkills = $_POST['skills'] ?? '';

            if (empty($rawName) || empty($rawEmail)) throw new Exception("Name and Email required.");

            $formattedName = formatName($rawName);
            $validatedEmail = validateEmail($rawEmail);
            if (!$validatedEmail) throw new Exception("Invalid email format.");

            $skillsArray = cleanSkills($rawSkills);
            if (empty($skillsArray)) throw new Exception("Enter at least one skill.");

            saveStudent($formattedName, $validatedEmail, $skillsArray);
            $message = "Student <strong>$formattedName</strong> saved!";
            $msgType = "success";
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
            $msgType = "error";
        }
    }

    // --- Logic for Uploading File ---
    if ($page == 'upload') {
        try {
            if (!isset($_FILES['portfolio']) || $_FILES['portfolio']['error'] == UPLOAD_ERR_NO_FILE) {
                throw new Exception("No file selected.");
            }
            $result = uploadPortfolioFile($_FILES['portfolio']);
            $message = $result;
            $msgType = "success";
        } catch (Exception $e) {
            $message = "Upload Failed: " . $e->getMessage();
            $msgType = "error";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portfolio Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; color: #333; }
        nav { background: #43b2b4ff; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        nav a { color: #fff; text-decoration: none; margin-right: 20px; font-weight: bold; }
        nav a:hover { text-decoration: underline; color: #f4f4f4; }
        .container { max-width: 800px; margin: 0 auto; }
        
        /* Messages */
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; }

        /* Forms */
        form { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea, input[type="file"] {
            width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        button { background: #74e8ecff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <h1>Student Portfolio Manager</h1>

    <!-- Navigation -->
    <nav>
        <a href="?page=home">Home</a>
        <a href="?page=add">Add Student</a>
        <a href="?page=view">View Students</a>
        <a href="?page=upload">Upload Portfolio</a>
    </nav>

    <!-- Global Message Display -->
    <?php if ($message): ?>
        <div class="<?php echo $msgType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Main Content Switch -->
    <?php switch ($page): 
        // =========================
        // CASE: HOME
        // =========================
        case 'home': ?>
            <h2>Welcome</h2>
            <p>Welcome to the Student Portfolio Manager</p>
            <p>Use the navigation menu above to manage student data and upload portfolio files.</p>
            <ul>
                <li><strong>Add Student:</strong> add student details to a text file.</li>
                <li><strong>View Students:</strong> Read from the file and display in a table.</li>
                <li><strong>Upload:</strong> Securely upload PDF or Image files.</li>
            </ul>
        <?php break; ?>

        <?php 
        // =========================
        // CASE: ADD STUDENT
        // =========================
        case 'add': ?>
            <h2>Add Student Info</h2>
            <form action="?page=add" method="POST">
                <label>Full Name:</label>
                <input type="text" name="name" placeholder="e.g. John Doe" required>

                <label>Email Address:</label>
                <input type="email" name="email" placeholder="e.g. john@example.com" required>

                <label>Skills (Comma separated):</label>
                <textarea name="skills" placeholder="PHP, HTML, CSS, MySQL" rows="3"></textarea>
                
                <button type="submit">Save Student</button>
            </form>
        <?php break; ?>

        <?php 
        // =========================
        // CASE: VIEW STUDENTS
        // =========================
        case 'view': ?>
            <h2>Registered Students</h2>
            <?php 
            // FIX: Use absolute path for reading as well
            $file = __DIR__ . DIRECTORY_SEPARATOR . 'students.txt';
            
            if (file_exists($file) && filesize($file) > 0) {
                $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                echo "<table>";
                echo "<thead><tr><th>Name</th><th>Email</th><th>Skills</th></tr></thead>";
                echo "<tbody>";
                foreach ($lines as $line) {
                    $student = json_decode($line, true);
                    if ($student) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($student['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($student['email']) . "</td>";
                        echo "<td>" . htmlspecialchars(implode(", ", $student['skills'])) . "</td>";
                        echo "</tr>";
                    }
                }
                echo "</tbody></table>";
            } else {
                echo "<p>No students found. <a href='?page=add'>Add one now</a>.</p>";
            }
            ?>
        <?php break; ?>

        <?php 
        // =========================
        // CASE: UPLOAD
        // =========================
        case 'upload': ?>
            <h2>Upload Portfolio File</h2>
            <form action="?page=upload" method="POST" enctype="multipart/form-data">
                <label>Select Portfolio File:</label>
                <p style="margin-top:0; color:#666;"><small>Allowed: JPG, PNG, PDF. Max Size: 2MB</small></p>
                
                <input type="file" name="portfolio" required>
                <br>
                <button type="submit">Upload File</button>
            </form>
        <?php break; ?>

        <?php default: ?>
            <p>Page not found.</p>
    <?php endswitch; ?>

    <hr style="margin-top: 40px;">
    <footer>
        <p>&copy; <?php echo date("Y"); ?> Student Portfolio Manager | Week 5 Workshop</p>
    </footer>
</div>

</body>
</html>