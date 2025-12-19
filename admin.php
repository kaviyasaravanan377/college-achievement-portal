<?php
include 'db_config.php';
$result = mysqli_query($conn, "SELECT * FROM achievements ORDER BY submitted_at DESC");
echo "<h2>All Achievements</h2>";
while ($row = mysqli_fetch_assoc($result)) {
echo "<p><b>{$row['role']}</b> - {$row['name']} ({$row['category']})
<a href='{$row['file_path']}' target='_blank'>View Certificate</a></p>";
}
?>