<?php
include 'db_config.php';
$name = $_POST['name'];
$dept = $_POST['department'];
$category = $_POST['category'];
$title = $_POST['title'];
$file = $_FILES['certificate']['name'];
$tmp = $_FILES['certificate']['tmp_name'];
$path = "uploads/".$file;
move_uploaded_file($tmp, $path);
$sql = "INSERT INTO achievements(role,name,department,category,title,file_path)
VALUES('Staff','$name','$dept','$category','$title','$path')";
mysqli_query($conn, $sql);
echo "<h3>Staff Achievement Submitted Successfully</h3>";
?>