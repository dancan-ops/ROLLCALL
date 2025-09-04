<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
    <?php 
    $id=$_GET['teacher_id'];
    echo $id;
    ?>
    </title>

    <style>
        body{
            background-image: url('../background.jpg');
            display: flex;
            gap: 10px;
            overflow-y: hidden;
        }

        .navigation {
            background-color: rgba(0, 0, 0, 0.3);
            height: 100vh;
            color: white;
            padding: 4vw;
        }

        .student_infor{
            background: white;
            width: 100%;
            display: flex;
            flex-direction: row;
            justify-content: center;
            height: 99vh;
            gap: 20px;
            padding: 20px 0;
        }

        a {
            color: white;
            text-align: left;
            margin-left: -3vw;
            display: block;
            font-size: 20px;
        }

        .user_image{
            border-radius: 50%;
            width: 400px;
            height: 400px;
            border: none;
            background: rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .buttons{
            border:none;
            background-color: none;
            padding: 4px 8px;
            border-radius: 2px;
            color: white;
            position: absolute;
            left: 42%;
            top: 60%;
        }

        .submit{
            background-color: #00bbc9;
            border-radius: none;
            color: white;
            border-radius: 4px;
            border:none;
            padding: 4px 20px;
        }
    </style>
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




<div class="student_infor">

    
   <?php 
    $teacher_id=$_GET['teacher_id'];

    $connection=new mysqli('localhost', 'root', '', 'rollcall');

    // Handle upload if form submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
        $uploadDir = "../uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Save file path in database
            $stmt = $connection->prepare("UPDATE teachers SET image_url=? WHERE id=?");
            $stmt->bind_param("si", $targetFile, $teacher_id);
            $stmt->execute();
        }
    }

    // Fetch student again (to show updated image)
    $pull=$connection->prepare("SELECT * FROM teachers WHERE id=?");
    $pull->bind_param("i", $teacher_id);
    $pull->execute();
    $output=$pull->get_result();

    $row = $output->fetch_assoc();

    $defaultImage='../user-solid (1).svg';
    $image = !empty($row['image_url']) ? $row['image_url'] : $defaultImage;
    ?>

    <div >
            <h2 style="color:red; display: block;">Facilitators information</h2>
        <div class="user_image"><img src="<?php echo htmlspecialchars($image); ?>" alt="User Image" width="400"></div>

        <form id="uploadForm" method="post" enctype="multipart/form-data" >
            <button class="buttons" type="button"  title="click to change user_image" onclick="document.getElementById('imageUpload').click();">
            <img src="../edit.png">
            </button>
            <input type="file" name="image" id="imageUpload" accept="image/*" style="display:none;">
        </form>
    </div>

    <div style=" width: 40vw; padding: 10vh 4vw; ">
        <form method="POST" action='updateTeachers.php'> 
    <input type="hidden" name="teacher_id" value="<?php echo $teacher_id?>">

    <label>First Name</label><br>
    <input type="text" name="first_name" value="<?php echo $row['first_name']?>"><br><br>

    <label>Second Name</label><br>
    <input type="text" name="second_name" value="<?php echo $row['second_name']?>"><br><br>

    <label>Last Name</label><br>
    <input type="text" name="last_name" value="<?php echo $row['last_name']?>"><br><br>

    <label>Password</label><br>
    <input type="password" name="password" placeholder="enter new password" title="due to security I can't show even you the new password"><br><br>

    <button type="submit" class="submit">Change/Edit</button>
</form>

    </div>
</div>

</div>

<script>
    document.getElementById("imageUpload").addEventListener("change", function() {
        document.getElementById("uploadForm").submit();
    });
</script>

</body>
</html>
