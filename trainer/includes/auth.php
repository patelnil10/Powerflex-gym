<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['trainer_id'])) {
    header("Location: login.php");
    exit;
}

$trainerId = intval($_SESSION['trainer_id']);
$trainerResult = $conn->query("SELECT * FROM trainers WHERE id=$trainerId LIMIT 1");
$trainerRow = $trainerResult ? $trainerResult->fetch_assoc() : null;

if (!$trainerRow) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
