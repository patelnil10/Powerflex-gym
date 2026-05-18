<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config/db.php';

if (!isset($_SESSION['member_id'])) {
    header('Location: login.php');
    exit;
}

$memberId = (int)$_SESSION['member_id'];
$memberResult = $conn->query("SELECT * FROM members WHERE id=$memberId LIMIT 1");
$memberRow = $memberResult ? $memberResult->fetch_assoc() : null;

if (!$memberRow) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$paymentResult = $conn->query("
    SELECT COUNT(*) AS total
    FROM payments
    WHERE member_id = $memberId
      AND LOWER(status) = 'completed'
");
$completedPaymentCount = ($paymentResult && ($paymentRow = $paymentResult->fetch_assoc()))
    ? (int)$paymentRow['total']
    : 0;
$hasCompletedPayment = $completedPaymentCount > 0;

if (!isset($requireCompletedPayment)) {
    $requireCompletedPayment = true;
}

if ($requireCompletedPayment && !$hasCompletedPayment) {
    header('Location: payment.php?msg=payment_required');
    exit;
}
?>
