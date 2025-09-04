<?php
$conn = new mysqli("localhost", "root", "", "rollcall");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['query'])) {
    $search = $_GET['query'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE first_name LIKE ? LIMIT 5");
    $searchTerm = "%" . $search . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<p><a href='thestudent.php?student_id=" . urlencode($row['student_id']) . "' class='edit'>" 
     . htmlspecialchars($row['first_name']) . "</a></p>";

        }
    } else {
        echo "<p>No matches found</p>";
    }
}
?>
