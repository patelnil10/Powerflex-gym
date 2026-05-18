<?php
require_once __DIR__ . '/../../config/env.php';

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname = getenv('DB_NAME') ?: 'powerflex_gym';

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Database Error");
}
?>
