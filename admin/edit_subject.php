<?php
session_start();

$connection = new mysqli('localhost', 'root', '', 'rollcall');

if ($connection->connect_error) {
    die('error connecting to the database' . $connection->connect_error);
}

$subject_id = intval($_GET['id']);

// ✅ Handle POST actions (abstract edits or teacher assignment)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // ---- Abstract save ----
    if (isset($_POST['abstract'])) {
        $subject_id = intval($_POST['subject_id']);
        $abstract   = trim($_POST['abstract']);

        // Step 1: fetch subject name (to build filename)
        $stmt = $connection->prepare("SELECT subject_name FROM subjects WHERE subject_id=?");
        $stmt->bind_param("i", $subject_id);
        $stmt->execute();
        $stmt->bind_result($subject_name);
        $stmt->fetch();
        $stmt->close();

        // Step 2: create filename (per subject)
        $filename = "../subjects/" . strtolower(str_replace(" ", "_", $subject_name)) . ".txt";

        // Step 3: save abstract into text file
        file_put_contents($filename, $abstract);

        // Step 4: update database
        $stmt = $connection->prepare("UPDATE subjects SET abstract_url=? WHERE subject_id=?");
        $stmt->bind_param("si", $filename, $subject_id);
        $stmt->execute();
        $stmt->close();

        // Step 5: refresh to show changes
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $subject_id);
        exit();
    }

    // ---- Add teacher to subject ----
    elseif (isset($_POST['addTeacherTo'])) {
        $teacher_id = intval($_POST['teacher_id']);
        $subject_id = intval($_POST['subject_id']);

        $stmt = $connection->prepare("INSERT IGNORE INTO teacher_subjects (teacher_id, subject_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $teacher_id, $subject_id);

        if (!$stmt->execute()) {
            echo "Error assigning teacher: " . $stmt->error;
        }
        $stmt->close();

        // refresh to prevent resubmission
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $subject_id);
        exit();
    }
}

// ✅ Fetch subject info
$statement = $connection->prepare("SELECT subject_name, abstract_url FROM subjects WHERE subject_id=?");
$statement->bind_param('i', $subject_id);
$statement->execute();
$statement->bind_result($subject_name, $abstract_url);
$statement->fetch();
$statement->close();

// ✅ Fetch teachers
$teachers = [];
$result = $connection->query("SELECT * FROM teachers ORDER BY first_name ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $teachers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Subject</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background-image: url('../background.jpg');
            font-family: sans-serif;
            color: white;
            display: flex;
            overflow-x: hidden;
        }

        .mid {
            background: none;
            border: none;
            color: blue;
            cursor: pointer;
        }

        .abstract {
            width: 78vw;
            margin-top: -48vw;
            background-color: #00747c;
            margin: 10px;
            padding: 2vh 2vw;
        }

        h2 {
            color: white;
        }

        .edit {
            background: none;
            border: none;
            padding: 0 10px;
            position: absolute;
            top: 6%;
            left: 90%;
        }

        .edit:hover {
            transform: scale(1.2);
            background: rgba(0, 0, 0, 0.3);
            cursor: pointer;
            border-radius: 4px;
        }

        .add {
            background: none;
            border: none;
            padding: 0 10px;
        }

        .add:hover {
            transform: scale(1.2);
            background: rgba(0, 0, 0, 0.3);
            cursor: pointer;
            border-radius: 4px;
        }

        .facilitators {
            border-radius: 12px;
            background-color: rgba(0, 0, 0, 0.3);
            margin: 10px;
            padding: 2vh 2vw;
        }

        .students{
            border-radius: 12px;
            background-color: rgba(0, 0, 0, 0.3);
            margin: 10px;
            padding: 2vh 2vw;
        }

        table {
            width: 76%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            color: #00bbc9;
        }
        tr {
            border-bottom: 1px solid white;
            color: white;
        }
        .navigation {
            background-color: rgba(0, 0, 0, 0.3);
            height: 100vh;
            color: white;
            padding: 4vw;

        }
        a {
            color: white;
            text-align: left;
            margin-left: -3vw;
            display: block;
            font-size: 20px;
        }

    </style>
    <script>
        function showEditor() {
            document.getElementById("abstractDisplay").style.display = "none";
            document.getElementById("abstractForm").style.display = "block";
        }
    </script>
</head>
<body>
    <div class="navigation">
        <h1 style="color: white;">Admin<br> Dashboard</h1>
        <ul>
            <a href="teachers.php">teachers</a>
            <a href="subject.php">subjects</a>
            <a href="students.php">students</a>
        </ul>
    </div>

    <div style="height: 100%; 
            padding: 0; 
            margin: 0;
            margin-top: 10px;
            max-height: 96vh;
            overflow-y: scroll;
            scrollbar-width: none;
            -ms-overflow-style: none">
    <div class="abstract">
        <h2><?php echo htmlspecialchars($subject_name); ?></h2>

        <!-- Display mode -->
        <div id="abstractDisplay">
            <?php if ($abstract_url && file_exists($abstract_url)): ?>
                <p><?php echo nl2br(htmlspecialchars(file_get_contents($abstract_url))); ?></p>
                <button onclick="showEditor()" class="edit"><img src="../edit.png"></button>
            <?php else: ?>
                <p>No abstract yet. <button onclick="showEditor()" class="mid">Change that</button></p>
            <?php endif; ?>
        </div>

        <!-- Edit mode -->
        <div id="abstractForm" style="display:none;">
            <form method="POST">
                <textarea name="abstract" rows="8" cols="180"><?php 
                    if ($abstract_url && file_exists($abstract_url)) {
                        echo htmlspecialchars(file_get_contents($abstract_url));
                    } 
                ?></textarea><br><br>
                <input type="hidden" name="subject_id" value="<?php echo $subject_id; ?>">
                <button type="submit">Save Abstract</button>
                <button type="button" onclick="location.reload()">Cancel</button>
            </form>
        </div>
    </div>

    <div class="facilitators">


        <h2>Facilitators</h2>

        
        <?php
$connection = new mysqli('localhost', 'root', '', 'rollcall');

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$subject_id = $_GET['id']; // assuming you pass subject id in URL e.g. ?id=2

$stmt = $connection->prepare("SELECT t.first_name 
                              FROM teachers t
                              JOIN teacher_subjects ts ON t.id = ts.teacher_id
                              WHERE ts.subject_id = ?");
$stmt->bind_param("i", $subject_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Teachers for this subject:</h3>";
if ($result->num_rows > 0) {
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['first_name']) . "</li>";
    }
    echo "</ul>";
} else {
    echo "No teachers found for this subject.";
}

$stmt->close();
$connection->close();
?>

<h3>others that you can add</h3>
<div>
   <table>
            <tr>
                <th>id</th>
                <th>name</th>
                <th>action</th>
            </tr>
        
            <?php if (count($teachers) > 0): ?>
                <?php foreach ($teachers as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['id']) ?></td>
                        <td><?= htmlspecialchars($t['first_name']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="teacher_id" value="<?= htmlspecialchars($t['id']) ?>">
                                <input type="hidden" name="subject_id" value="<?= $subject_id ?>">
                                <button class="add" name="addTeacherTo"><img src="../add.png"></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="3" style="text-align:center;">No teachers found.</td></tr>
            <?php endif; ?>
        </table> 
</div>
        
    </div>

    <div class="students">
        <?php  
        $conn=new mysqli('localhost', 'root', '', 'rollcall');

        if ($conn->connect_error) {
            die("connection failed".$conn->connect_error);
        }

        $sql="SELECT s.first_name, ss.student_id FROM student_subject ss JOIN students s ON ss.student_id=s.student_id WHERE ss.subject_id=$subject_id ";

        $getStudents=$conn->query($sql);

        if (!$getStudents) {
            die("query failed".$conn->connect_error);
        }

        echo "<table style='width=50%;'>";
        echo "<tr>
                <th>student id</th>
                <th>student name<th>
            <tr>";

        while($row=$getStudents->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$row['student_id']."<td>";
            echo "<td >".$row['first_name']."<td>";
            echo "<tr>";
        }

        echo "</table>";

        $conn->close();
        ?>
    </div>

</div>
</body>
</html>
