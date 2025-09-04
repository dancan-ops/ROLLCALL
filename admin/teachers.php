<?php
$conn = new mysqli("localhost", "root", "", "rollcall");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle Add Teacher
if (isset($_POST['add_teacher'])) {
    $name = trim($_POST['teacher_name']);
    $password = password_hash($_POST['teacher_password'], PASSWORD_DEFAULT);

    if ($name && $_POST['teacher_password']) {
        $stmt = $conn->prepare("INSERT INTO teachers (first_name, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $password);
        if ($stmt->execute()) {
            $message = "✅ Teacher added successfully!";
        } else {
            $message = "❌ Error adding teacher.";
        }
        $stmt->close();
    }
}


// Handle Delete Teacher
if (isset($_POST['delete_teacher']) && isset($_POST['delete_teacher_id'])) {
    $teacher_id = intval($_POST['delete_teacher_id']); // make sure it's a number

    $stmt = $conn->prepare("DELETE FROM teachers WHERE id = ?");
    $stmt->bind_param("i", $teacher_id);
    if ($stmt->execute()) {
        $message = "🗑️ Teacher deleted successfully!";
    } else {
        $message = "❌ Error deleting teacher.";
    }
    $stmt->close();
}

// Fetch all teachers
$teachers = [];
$result = $conn->query("SELECT * FROM teachers ORDER BY first_name ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $teachers[] = $row;
    }
}


$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teachers Management</title>
    <style>
        body {
            font-family: sans-serif;
            background-image: url('../background.jpg');
            display: flex;
            gap: 4px;
            overflow-x: hidden;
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
            text-decoration: none;
        }
        th, td {
            padding: 10px;
            text-align: left;
            text-decoration: none;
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

        .listOfTeachers {
            margin-top: 19vh;
            width: 100%;
            position: absolute;
            clip-path: path("M0,12 A 10,10 0,0,1 12,0 L 760,0 A 10,10 0,0,1 772,12 L 772,140 A 10,10 0,0,0 784,152 L 1188,152 A 10,10 0,0,1 1200,164 L 1200,588 A 10,10 0,0,1 1188,600 L 12, 600 A 10,10 0,0,1 0,588 Z");
            background-color: rgba(255, 255, 255, 0.2);
            height: 100vh;
            padding: 2vw;
        }

        .addTeacher {
            padding-left: 28px;
            padding-right: 28px;
            position: absolute;
            left: 71vw;
            top: 2vh;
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
        <div class="addTeacher">
            <h1 style="color:white;">Teachers Management</h1>
            

            <!-- Add Teacher Form -->
            <form method="POST">
                <input type="text" name="teacher_name" placeholder="Teacher Name" required><br><br>
                <input type="password" name="teacher_password" placeholder="Password" required><br><br>
                <button type="submit" name="add_teacher">Add Teacher</button>
            </form>   
        </div>
        
        <div class="listOfTeachers">
            <h2 style="font-size: 48px; color: #00747c;">Current Teachers</h2>
            <div class="theEndless">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Teacher Name</th>
                    </tr>
                    <?php if (count($teachers) > 0): ?>
                        <?php foreach ($teachers as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['id']) ?></td>
                                <td><a href="theteacher.php?teacher_id=<?= $t['id'] ?>" class="edit"><?= htmlspecialchars($t['first_name']) ?></a></td>
                                <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="delete_teacher_id" value="<?= $t['id'] ?>">
                    <button type="submit" name="delete_teacher" style="background:none; border:none; padding:0; cursor:pointer;">
                        <img src="../delete.png" alt="Delete">
                    </button>
                </form>
            </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" style="text-align:center;">No teachers found.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

  
<?php if (!empty($message)): ?>
    <div id="flashMessage" class="flash-message">
        <?= htmlspecialchars($message) ?>
    </div>
    <script>
        // Make the message disappear after 2 seconds
        setTimeout(() => {
            const msg = document.getElementById("flashMessage");
            if (msg) {
                msg.style.transition = "opacity 0.5s ease";
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 500); // remove after fade
            }
        }, 2000);
    </script>
<?php endif; ?>

</body>
</html>
