<?php
require_once __DIR__ . '/env.php';

$razorpayKeyId = getenv('RAZORPAY_KEY_ID');
$razorpayKeySecret = getenv('RAZORPAY_KEY_SECRET');
$razorpayCurrency = getenv('RAZORPAY_CURRENCY');

if (!defined('RAZORPAY_KEY_ID')) {
    define('RAZORPAY_KEY_ID', $razorpayKeyId);
}

if (!defined('RAZORPAY_KEY_SECRET')) {
    define('RAZORPAY_KEY_SECRET', $razorpayKeySecret);
}

if (!defined('RAZORPAY_CURRENCY')) {
    define('RAZORPAY_CURRENCY', $razorpayCurrency);
}
?>
