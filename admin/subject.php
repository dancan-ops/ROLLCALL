<?php
$conn = new mysqli("localhost", "root", "", "rollcall");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle Add Subject
if (isset($_POST['add_subject'])) {
    $subject_name = trim($_POST['subject_name']);

    if ($subject_name) {
        $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
        $stmt->bind_param("s", $subject_name);
        if ($stmt->execute()) {
            $message = "✅ Subject added successfully!";
        } else {
            $message = "❌ Error adding subject.";
        }
        $stmt->close();
    }
}

// Handle Delete Subject
if (isset($_POST['delete_subject']) && isset($_POST['delete_subject_id'])) {
    $subject_id = intval($_POST['delete_subject_id']); // make sure it's a number

    $stmt = $conn->prepare("DELETE FROM subjects WHERE subject_id = ?");
    $stmt->bind_param("i", $subject_id);
    if ($stmt->execute()) {
        $message = "🗑️ Subject deleted successfully!";
    } else {
        $message = "❌ Error deleting subject.";
    }
    $stmt->close();
}


// Fetch all subjects
$subjects = [];
$result = $conn->query("SELECT subject_id, subject_name FROM subjects ORDER BY subject_name ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Subjects Management</title>
    <style>
        body {
            font-family: sans-serif;
            background-image: url('../background.jpg');
            display: flex;
            gap: 4px;
            overflow-x: hidden;
            overflow-y: hidden;
            margin: 0;
        }

        /* Warning message for small screens */
        .small-screen-warning {
            display: none;
            text-align: center;
            padding: 50px;
            color: white;
            background: black;
            font-size: 24px;
            width: 100%;
            height: 100vh;
        }

        @media (max-width: 1199px) {
            .container, .navigation {
                display: none !important; /* hide dashboard */
            }
            .small-screen-warning {
                display: block; /* show warning */
            }
        }

        h1 {
            text-align: center;
            color: #333;
        }
        form {
            gap: 12px;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="password"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            padding: 10px 14px;
            background: #00bbc9;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease-in-out;
        }
        button:hover {
            background: #009aa5;
        }
        .flash-message {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background: #00bbc9;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    font-weight: bold;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
    z-index: 9999;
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

        .navigation a{font-size: 20px}

        a {
            color: white;
            text-align: left;
            margin-left: -3vw;
            display: block;
        }

        .listOfSubjects {
            margin-top: 12vh;
            width: 100%;
            position: absolute;
            clip-path: path("M0,12 A 10,10 0,0,1 12,0 L 760,0 A 10,10 0,0,1 772,12 L 772,140 A 10,10 0,0,0 784,152 L 1188,152 A 10,10 0,0,1 1200,164 L 1200,588 A 10,10 0,0,1 1188,600 L 12, 600 A 10,10 0,0,1 0,588 Z");
            background-color: rgba(255, 255, 255, 0.2);
            height: 100vh;
            padding: 2vw;
        }

        .addSubject  {
            padding-left: 28px;
            padding-right: 28px;
            position: absolute;
            top: 1vh;
            left: 72vw;
            color: white;
            border: 2px solid white;
            border-radius: 12px;
        }

        .theEndless {
            max-height: 350px;
            overflow-y: scroll;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .theEndless::-webkit-scrollbar {
            display: none;
        }

        .edit{background: none;
            border:none;
            padding: 0;
            margin: 0;
            text-decoration: none;
        }

         .edit:hover{
            transform: scale(1.1);
            cursor: pointer;
            border-radius: 4px;
        }

        .deleted{
           border: none;
            padding: 0;
            margin: 0; 
        }

       

    </style>

</head>
<body>
     <div class="small-screen-warning">
        ⚠️ Please use a bigger screen for best experience.
    </div>

    <div class="navigation">
        <h1 style="color: white;">Admin<br> Dashboard</h1>
        <ul>
            <a href="teachers.php">teachers</a>
            <a href="subject.php">subjects</a>
            <a href="students.php">students</a>
        </ul>
    </div>
    <div class="container">

        <div class="addSubject">
        <h1>Subjects Management</h1>

        <!-- Add Subject Form -->
        <form method="POST">
            <input type="text" name="subject_name" placeholder="Subject Name" required><br><br>
            <button type="submit" name="add_subject">Add Subject</button>
        </form>
    </div>

        <div class="listOfSubjects">
        <h2>Current Subjects</h2>
        <div class="theEndless">
        <table>
            <tr>
                <th>ID</th>
                <th>Subject Name</th>
                <th>action</th>
            </tr>
            <?php if (count($subjects) > 0): ?>
                <?php foreach ($subjects as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['subject_id']) ?></td>
                        <td>
                            <a href="edit_subject.php?id=<?= $s['subject_id'] ?>" class="edit">
                                <?= htmlspecialchars($s['subject_name']) ?></td>
                            </a>
                       
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="delete_subject_id" value="<?= $s['subject_id'] ?>">
                                <button type="submit" name="delete_subject" style="background:none; border:none; padding:0; cursor:pointer;">
                                    <img src="../delete.png" alt="Delete">
                                </button>
                            </form>
                        </td>
                    </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" style="text-align:center;">No subjects found.</td></tr>
                    <?php endif; ?>
            </table>
            </div>
        </div>
    </div>
</body>
</html>

