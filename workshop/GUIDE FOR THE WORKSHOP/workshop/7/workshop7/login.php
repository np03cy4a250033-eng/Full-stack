<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$student_id = $_POST['student_id'];
	$password = $_POST['password'];

	$stmt = $conn->prepare("SELECT id, name, password FROM students WHERE student_id = ?");
	$stmt->bind_param("s", $student_id);
	$stmt->execute();
	$result = $stmt->get_result();

	if ($result->num_rows > 0) {
		$row = $result->fetch_assoc();

		if (password_verify($password, $row['password'])) {
			$_SESSION['logged_in'] = true;
			$_SESSION['name'] = $row['name'];

			header("Location: dashboard.php");
			exit();
		} else {
			echo "Invalid Password!";
		}
	} else {
		echo "Student ID not found!";
	}
	$stmt->close();
}
?>

<!DOCTYPE html>
<html>

<head>
	<title>Login</title>
</head>

<body>
	<h2>Student Login</h2>
	<form method="post" action="">
		Student ID: <input type="text" name="student_id" required><br><br>
		Password: <input type="password" name="password" required><br><br>
		<button type="submit">Login</button>
	</form>
	<a href="register.php">Register Here</a>
</body>

</html>