<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$student_id = $_POST['student_id'];
	$name = $_POST['name'];
	$password = $_POST['password'];

	$hashed_password = password_hash($password, PASSWORD_BCRYPT);

	$stmt = $conn->prepare("INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)");
	$stmt->bind_param("sss", $student_id, $name, $hashed_password);

	if ($stmt->execute()) {
		header("Location: login.php");
		exit();
	} else {
		echo "Error: " . $stmt->error;
	}
	$stmt->close();
}
?>

<!DOCTYPE html>
<html>

<head>
	<title>Register</title>
</head>

<body>
	<h2>Student Registration</h2>
	<form method="post" action="">
		Student ID: <input type="text" name="student_id" required><br><br>
		Name: <input type="text" name="name" required><br><br>
		Password: <input type="password" name="password" required><br><br>
		<button type="submit">Register</button>
	</form>
</body>

</html>