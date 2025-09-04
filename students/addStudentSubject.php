<?php 

$connection=new mysqli('localhost', 'root', '', 'rollcall');

$stmt=$connection->prepare("INSERT student_subject (student_id subject_id) WHERE id=?");

$stmt=$connection->bind_param("iii")_
?>