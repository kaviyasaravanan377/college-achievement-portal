<?php
include 'db_config.php';
$name = $_POST['name'];
$reg = $_POST['register_no'];
$dept = $_POST['department'];
$category = $_POST['category'];
$title = $_POST['title'];
$prize = $_POST['prize'];
$file = $_FILES['certificate']['name'];
$tmp = $_FILES['certificate']['tmp_name'];
$path = "uploads/".$file;
move_uploaded_file($tmp, $path);
$sql = "INSERT INTO achievements(role,name,register_no,department,category,title,prize,file_path)
VALUES('Student','$name','$reg','$dept','$category','$title','$prize','$path')";
mysqli_query($conn, $sql);
echo "<h3>Student Achievement Submitted Successfully</h3>";
?>