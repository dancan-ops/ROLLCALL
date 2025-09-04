<?Php 
 $connection=new mysqli('localhost', 'root', '', 'rollcall');

 if ($connection->connect_error) {
 	die("connection failed". 	$connection->connect_error);
 }

 $pull=$connection->query("SELECT * FROM students ORDER BY first_name ASC");
 $students=[];
if ($pull && $pull->num_rows > 0) {
    while ($row = $pull->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>students</title>
	 <style>
	 	body{
	 		background-image: url('../background.jpg');
	 		display: flex;
	 		gap: 20px;
	 	}

	 	.navigation {
            background-color: rgba(0, 0, 0, 0.3);
            height: 100vh;
            color: white;
            padding: 4vw;
        }

        .container{
        	border-radius: 12px;
        	max-height: 88vh;
        	background: rgba(255, 255, 255, 0.3);
        	margin-top: 2vh;
        	width: 100%;
        	padding: 2vw;
        	width: 72vw;
        }


       a {
            color: white;
            text-align: left;
            margin-left: -3vw;
            display: block;
            font-size: 20px;
        }

         h1 {
            text-align: center;
            color: #333;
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

        #search{
        	width: 100%;
        	height: 4vh;
        	margin-top: 1vh;
        	border-radius: 6px;
        }

        #results{
        	background: rgba(0, 0, 0, 0.3);
        	color: white;
        }

       .edit{
       	text-align: left;
       	padding-left: 4vw;
       	text-decoration: none;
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

    <div width="100%">

    	<input type="text" id="search" placeholder="Search students by name" >

		<div id="results"></div>

		<script>
		document.getElementById("search").addEventListener("keyup", function() {
		    let query = this.value;

		    if (query.length > 0) {
		        let xhr = new XMLHttpRequest();
		        xhr.open("GET", "search.php?query=" + query, true);
		        xhr.onload = function() {
		            if (xhr.status === 200) {
		                document.getElementById("results").innerHTML = xhr.responseText;
		            }
		        }
		        xhr.send();
		    } else {
		        document.getElementById("results").innerHTML = "";
		    }
		});
		</script>

    	<div class="container">

    	<h2>Students</h2>
    	<table>
    		<tr>
                <th>student_id</th>
    			<th>name</th>
    		</tr>
    	<?php
    	foreach ($students as $student):
    	?>

    	<tr>
            <td><?=  htmlspecialchars($student['student_id']);?></td>
    		<td><a href="thestudent.php?student_id=<?= $student['student_id'] ?>" class="edit"><?=  htmlspecialchars($student['first_name']);?></a></td>
    	</tr>

    <?php endforeach; ?>
    	<table>
    	</div>
    </div>

</body>
</html>