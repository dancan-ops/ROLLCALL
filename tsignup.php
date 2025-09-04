<?php
session_start();

$conn = new mysqli("localhost", "root", "", "rollcall");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT password FROM teachers WHERE first_name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $stored_hash = $user['password'];

            // Check if password is hashed (PHP hashes usually start with $2y$ or $argon2)
            if (preg_match('/^\$2y\$|^\$argon2/', $stored_hash)) {
                // Hashed password
                $valid = password_verify($password, $stored_hash);
            } else {
                // Plaintext password (temporary manual entry)
                $valid = ($password === $stored_hash);
            }

            if ($valid) {
                $_SESSION['username'] = $username;
                header("Location: teachersDashboard.php");
                exit;
            } else {
                echo "<p style='color:red'>❌ Wrong password.</p>";
            }
        } else {
            echo "<p style='color:red'>⚠️ User not found.</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color:red'>Please enter username and password.</p>";
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>sign in</title>

	<style>
		body{
	display: flex;
	flex-direction: column;
	align-content: center;
	justify-content: center;
	align-items: center;
	background-image: url('background.jpg');
	font-family: sans-serif;
	height: 90vh;
}

.details{
	width: 24vw;
	background-color: rgba(255, 255, 255, 0.3);
	padding: 12px;
	border-radius: 12px;
	display: flex;
	justify-content: center;

}
	</style>
</head>
<body>

	<div class="details">

		<form action="" method="POST">
			<h2>welcome to roll call</h2><p style="color: white;">this is the teachers sign up page</p>
			<div><label>username</label><br><input type="text" name="username"></div>
			<div><label>password</label><br><input type="password" name="password"></div><br>
			<div><input type="submit" value="signin" style="width: 12vw; height: 4vh; background: #00bbc9; border: none; border-radius: 4px;"></div><br>

			<a href="signin.php"><p>dont have an account? </p></a>
		</form>
	</div>

</body>
</html>