<?Php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "rollcall");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Ensure teacher is logged in
if (!isset($_SESSION['username'])) {
    die("<p>Please log in first.</p>");
}

$username = $_SESSION['username'];

// Get teacher ID
$stmt = $conn->prepare("SELECT id FROM teachers WHERE first_name = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->bind_result($teacher_id);
$stmt->fetch();
$stmt->close();

// Handle subject selection
if (isset($_POST['subject_id'])) {
    $subject_id = intval($_POST['subject_id']);

    // Prevent duplicate entries
    $check = $conn->prepare("SELECT * FROM teacher_subject WHERE teacher_id = ? AND subject_id = ?");
    $check->bind_param("ii", $teacher_id, $subject_id);
    $check->execute();
    $result = $check->get_result();

 
    $check->close();
}

// Get all subjects
$subjects = [];
$result = $conn->query("SELECT * FROM subjects ORDER BY subject_name ASC");
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

// Get subjects teacher is assigned to
$assigned = [];
$query = $conn->prepare("
    SELECT s.subject_name 
    FROM teacher_subjects ts
    JOIN subjects s ON ts.subject_id = s.subject_id
    WHERE ts.teacher_id = ?
");
$query->bind_param("i", $teacher_id);
$query->execute();
$res = $query->get_result();
while ($row = $res->fetch_assoc()) {
    $assigned[] = $row['subject_name'];
}
$query->close();

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alumni+Sans+Pinstripe:ital@0;1&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 90vh;
            background-image: url('background.jpg');
            font-family: 'Times New Roman', serif;
            color: white;
        }
        h1 {
            font-family: "Alumni Sans Pinstripe", sans-serif;
            font-weight: 400;
            font-style: normal;
            font-size: 4em;
        }
        .avatar {
            background: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 48px;
            color: black;
            margin-right: 10px;
        }
        .container {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 12px;
            max-width: 500px;
        }
        select, button {
            padding: 8px;
            font-size: 14px;
            border-radius: 6px;
            border: none;
        }
        button {
            background: #00bbc9;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background: #009aa5;
        }
        .message {
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h1>ROLL CALL</h1>
    <div style="display: flex; align-items: center;">
        <div class="avatar"><?= htmlspecialchars($username[0]) ?></div>
        <p>Welcome, <?= htmlspecialchars($username) ?>!</p>
    </div>
    <hr>

    <div class="container">
        <?php if ($message) echo "<p class='message'>$message</p>"; ?>

       
        <h2>Your Assigned Subjects</h2>
        <?php if (!empty($assigned)): ?>
            <ul>
                <?php foreach ($assigned as $subj): ?>
                    <li><?= htmlspecialchars($subj) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>You have not been assigned any subjects yet.</p>
        <?php endif; ?>
    </div>

</body>
</html>
