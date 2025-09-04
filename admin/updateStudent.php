<?php
$connection = new mysqli('localhost', 'root', '', 'rollcall');

if ($connection->connect_error) {
    die("failed " . $connection->connect_error);
}

$first_name   = $_POST['first_name'];
$second_name  = $_POST['second_name'];
$last_name    = $_POST['last_name'];
$password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
$student_id   = $_POST['student_id'];

// Prepare statement
$stmt = $connection->prepare("UPDATE students 
    SET first_name=?, second_name=?, last_name=?, password=? 
    WHERE student_id=?");

// Bind parameters (s = string, i = integer)
$stmt->bind_param("ssssi", $first_name, $second_name, $last_name, $password, $student_id);

$stmt->execute();



// Optional: check if any row was updated
if ($stmt->affected_rows > 0) {
    // success
    header("Location: thestudent.php?student_id=" . $student_id);
    exit();
} else {
    echo "⚠️ No row updated. Maybe wrong ID?";
    echo $student_id;
}
?>

?>
?>