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

if (RAZORPAY_KEY_ID === 'rzp_test_your_key_id' || RAZORPAY_KEY_SECRET === 'your_key_secret') {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Razorpay test keys are not configured.']);
    exit;
}

$memberId = (int)$_SESSION['member_id'];
$memberQ = $conn->query("
    SELECT m.id, m.name, m.email, m.phone, mp.price
    FROM members m
    LEFT JOIN membership_plans mp ON mp.id = m.plan_id
    WHERE m.id = $memberId
    LIMIT 1
");

if (!$memberQ || $memberQ->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Member not found']);
    exit;
}

$member = $memberQ->fetch_assoc();
$amount = isset($member['price']) ? (float)$member['price'] : 0;

if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No payable membership amount found.']);
    exit;
}

$amountPaise = (int)round($amount * 100);
$receipt = 'm' . $memberId . '_r' . time();

$payload = json_encode([
    'amount' => $amountPaise,
    'currency' => RAZORPAY_CURRENCY,
    'receipt' => $receipt,
    'notes' => [
        'member_id' => (string)$memberId
    ]
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to reach payment gateway.']);
    exit;
}

$order = json_decode($response, true);
if ($httpCode < 200 || $httpCode >= 300 || !is_array($order) || empty($order['id'])) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to create Razorpay order.']);
    exit;
}

echo json_encode([
    'success' => true,
    'key' => RAZORPAY_KEY_ID,
    'amount' => $amountPaise,
    'currency' => RAZORPAY_CURRENCY,
    'order_id' => $order['id'],
    'name' => $member['name'] ?? 'Gym Member',
    'email' => $member['email'] ?? '',
    'contact' => $member['phone'] ?? ''
]);
?>
