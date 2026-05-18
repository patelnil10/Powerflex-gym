<?php
include("../config/db.php");
$pwd = md5("12345");
mysqli_query($conn, "INSERT IGNORE INTO admin (username, password) VALUES ('admin', '$pwd')");
mysqli_query($conn, "UPDATE admin SET password='$pwd' WHERE username='admin'");
echo "Admin ready: admin / 12345";
?>
