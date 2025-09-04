<?php
if (!empty($_POST['username']) && !empty($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $conn = new mysqli('localhost', 'root', '', 'rollcall'); // no space in DB name
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $conn->real_escape_string($username);
    $hashed = $conn->real_escape_string($hashed);

    $sql = "INSERT INTO students (first_name, password) VALUES ('$username', '$hashed')";

    if ($conn->query($sql) === TRUE) {
         session_start();
		$_SESSION['username'] = $username;
		header("Location: studentDashboard.php");
		exit;
    } else {
        echo "Error: " . $conn->error;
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
        body {
            margin: 0;
            height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('../background.jpg');
            font-family: sans-serif;
        }
        .details {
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
        <form method="post" action="">
            <h2>welcome to roll call</h2>
            <p style="color: white;">this is the students sign up page</p>
            <div><label>username</label><br><input type="text" name="username" required></div>
            <div><label>password</label><br><input type="password" name="password" required></div><br>
            <div><input type="submit" value="signin" style="width: 12vw; height: 4vh; background: #00bbc9; border: none; border-radius: 4px;"></div><br>
            <a href="signup.php"><p>you already have an account? </p></a>
        </form>
    </div>
</body>
</html>
