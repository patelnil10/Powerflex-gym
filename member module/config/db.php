<?php
$conn = mysqli_connect("localhost", "root", "", "powerflex_gym");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>