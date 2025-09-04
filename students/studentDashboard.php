<?php
session_start();
$conn = new mysqli("localhost", "root", "", "rollcall");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if logged in
if (!isset($_SESSION['username'])) {
    die("<p>Please log in first.</p>");
}

// Get logged-in student
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT * FROM students WHERE first_name = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$student_id = $student['student_id'];
$_SESSION['student_id'] = $student_id;
$stmt->close();

$message = "";

// Fetch available subjects
$subjects = [];
$result = $conn->query("SELECT * FROM subjects ORDER BY subject_name ASC");
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
}

// Add subject
if (isset($_POST['add_subject'])) {
    $subject_id = $_POST['add_subject_id'];
    $statement = $conn->prepare("INSERT INTO student_subject (student_id, subject_id) VALUES (?, ?)");
    $statement->bind_param("ii", $student_id, $subject_id);

    if ($statement->execute()) {
        $message = "Successfully updated content";
    } else {
        $message = "Error: " . $statement->error;
    }
    $statement->close();
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploadDir = "uploads/"; // relative to your project root
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        // Save relative path (uploads/filename.jpg) in DB
        $stmt = $conn->prepare("UPDATE students SET image_url=? WHERE student_id=?");
        $stmt->bind_param("si", $targetFile, $student_id);
        $stmt->execute();
        $stmt->close();
        $message = "Profile image updated successfully!";
    } else {
        $message = "Error uploading file.";
    }
}

// Fetch student again (to show updated image)
$pull = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$pull->bind_param("i", $student_id);
$pull->execute();
$output = $pull->get_result();
$row = $output->fetch_assoc();
$pull->close();

$defaultImage = 'user-solid (1).svg';
$image = !empty($row['image_url']) ? $row['image_url'] : $defaultImage;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Select Subjects</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alumni+Sans+Pinstripe:ital@0;1&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            height: 90vh;
            background-image: url('../background.jpg');
            font-family: sans-serif;
            color: white;
            display: flex;
            overflow-x: hidden;
            width: 100vw;
        }
        h1 {
            font-family: "Alumni Sans Pinstripe", sans-serif;
            font-weight: 400;
            font-size: 4em;
        }
        .subjects-list {
            margin-top: 20px;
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
        .user_image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
        }
        .user {
            background-color: #00747c;
            height: 100vh;
            padding-left: 2vw;
            width: 24vw;
        }
        a {
            color: white;
            text-decoration: none;
        }
        .edit:hover {
            transform: scale(1.1);
            cursor: pointer;
            border-radius: 4px;
        }
        #popup {
            position: fixed;
            top: 20px;
            right: 30%;
            background: #00bbc9;
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.2);
            font-size: 16px;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        #popup.show {
            opacity: 1;
        }
        .buttons {
            border: none;
            background: none;
            padding: 4px 8px;
            position: absolute;
            top: 48%;
            left: 12%;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="user">
        <h1>ROLL CALL</h1><hr>
        <div class="user_image">
            <img src="<?= htmlspecialchars($image) ?>" width="200px" alt="User Image">
        </div>

        <p>Welcome, <?= htmlspecialchars($username) ?>!</p>
        <form id="uploadForm" method="post" enctype="multipart/form-data" action="">
            <button class="buttons" type="button" title="Click to change user image" onclick="document.getElementById('imageUpload').click();">
                <img src="../edit.png" alt="Edit">
            </button>
            <input type="file" name="image" id="imageUpload" accept="image/*" style="display:none;">
        </form>

        <h2 style="color:#00747c">..............................................</h2>
    </div>

    <div style="width: 90vw; padding: 2vw; max-height: 98vh; overflow-y: scroll; scrollbar-width: none; -ms-overflow-style: none">
        <div id="content"></div>
        <div id="popup"><?php if ($message) echo "<script>showPopup('$message');</script>"; ?></div>

        <div class="subjects-list">
            <h2>Subjects selected:</h2>
            <?php
            $choosenSubjects = [];
            $requests = $conn->prepare(
                "SELECT s.subject_id AS id, s.subject_name
                 FROM student_subject sus
                 JOIN subjects s ON s.subject_id = sus.subject_id
                 WHERE sus.student_id = ?
                 ORDER BY s.subject_name ASC"
            );
            $requests->bind_param("i", $student_id);
            $requests->execute();
            $result = $requests->get_result();
            while ($r = $result->fetch_assoc()) {
                $choosenSubjects[] = $r;
            }
            $requests->close();

            if (!empty($choosenSubjects)) {
                echo "<ol type='I'>";
                foreach ($choosenSubjects as $subject) {
                   
                    echo "<a href='#' onclick='loadSubject(". $subject['id'].")'>";
                    echo "<li>" . htmlspecialchars($subject['subject_name']) . "</li>";
                    echo "</a>";
                }
                echo "</ol>";
            } else {
                echo "<p>No subjects selected.</p>";
            }
            ?>
        </div>

        <div class="otherSubjects">
            <h2>Other subjects you can choose from</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Subject Name</th>
                    <th>Action</th>
                </tr>
                <?php if (count($subjects) > 0): ?>
                    <?php foreach ($subjects as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['subject_id']) ?></td>
                            <td>
                                <a href="#" onclick="loadSubject(<?= $s['subject_id'] ?>)">
                                    <?= htmlspecialchars($s['subject_name']) ?>
                                </a>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="add_subject_id" value="<?= $s['subject_id'] ?>">
                                    <button type="submit" name="add_subject" style="background:none; border:none; cursor:pointer;">
                                        <img src="../add.png" alt="Add">
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center;">No subjects found.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

    <script>
    document.getElementById("imageUpload").addEventListener("change", function() {
        document.getElementById("uploadForm").submit();
    });

    function showPopup(message) {
        var popup = document.getElementById("popup");
        popup.innerText = message;
        popup.classList.add("show");
        setTimeout(function() {
            popup.classList.remove("show");
        }, 3000);
    }

    function loadSubject(subjectId) {
        fetch("subject.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ id: subjectId })
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById("content").innerHTML = html;
        })
        .catch(error => {
            console.error("Error:", error);
        });
    }
    </script>
</body>
</html>
<?php $conn->close(); ?>
