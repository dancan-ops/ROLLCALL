<?php
$connection = new mysqli('localhost', 'root', '', 'rollcall');

// check for connection error
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// get raw JSON from fetch
$data = json_decode(file_get_contents("php://input"), true);
$subjectId = $data['id'] ?? null;

if (!$subjectId) {
    echo "<p>No subject ID given.</p>";
    exit;
}

// prepare and bind
$stmt = $connection->prepare("SELECT subject_name, abstract_url FROM subjects WHERE subject_id = ?");
$stmt->bind_param("i", $subjectId);
$stmt->execute();

// get result
$result = $stmt->get_result();
$subject = $result->fetch_assoc();

if (!$subject) {
    echo "<p>Subject not found.</p>";
    exit;
}

// read file contents
$fileContent = "";
if (!empty($subject['abstract_url'])) {
    $fileContent = @file_get_contents($subject['abstract_url']);
}
?>

<div style="padding:20px; background: #cacaca; color: black; width: 76vw; ">
  <h2 ><?= htmlspecialchars($subject['subject_name']) ?></h2>
  
    <p style="margin-top:10px; padding:10px; "><?= nl2br(htmlspecialchars($fileContent)) ?></p>
  </div>
</div>
