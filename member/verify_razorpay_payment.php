<?php
session_start();
require_once '../config/db.php';
require_once '../config/razorpay.php';

header('Content-Type: application/json');

if (!isset($_SESSION['member_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$memberId = (int)$_SESSION['member_id'];
$razorpayOrderId = isset($_POST['razorpay_order_id']) ? trim($_POST['razorpay_order_id']) : '';
$razorpayPaymentId = isset($_POST['razorpay_payment_id']) ? trim($_POST['razorpay_payment_id']) : '';
$razorpaySignature = isset($_POST['razorpay_signature']) ? trim($_POST['razorpay_signature']) : '';

if ($razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing payment verification fields.']);
    exit;
}

$generatedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, RAZORPAY_KEY_SECRET);
if (!hash_equals($generatedSignature, $razorpaySignature)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid payment signature.']);
    exit;
}

$amountQ = $conn->query("
    SELECT mp.price
    FROM members m
    LEFT JOIN membership_plans mp ON mp.id = m.plan_id
    WHERE m.id = $memberId
    LIMIT 1
");
$amount = 0;
if ($amountQ && $amountQ->num_rows === 1) {
    $amountRow = $amountQ->fetch_assoc();
    $amount = isset($amountRow['price']) ? (float)$amountRow['price'] : 0;
}

if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No valid payable amount found.']);
    exit;
}

$safeAmount = $conn->real_escape_string((string)$amount);
$safeMethod = $conn->real_escape_string('Razorpay');
$safeStatus = $conn->real_escape_string('Completed');

$insertSql = "
    INSERT INTO payments (member_id, amount, payment_method, status, payment_date)
    VALUES ($memberId, '$safeAmount', '$safeMethod', '$safeStatus', NOW())
";

if (!$conn->query($insertSql)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Payment verified, but saving failed.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Payment successful and saved.']);
?>
