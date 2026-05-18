<?php
$requireCompletedPayment = false;
require_once __DIR__ . '/includes/auth.php';
require_once '../config/razorpay.php';

$id = $memberId;
$result = $conn->query("SELECT * FROM payments WHERE member_id=$id ORDER BY payment_date DESC");
$memberQ = $conn->query("
    SELECT m.name, m.email, m.phone, mp.plan_name, mp.price
    FROM members m
    LEFT JOIN membership_plans mp ON mp.id = m.plan_id
    WHERE m.id = $id
    LIMIT 1
");
$member = ($memberQ && $memberQ->num_rows > 0) ? $memberQ->fetch_assoc() : null;
$canPayOnline = $member && isset($member['price']) && (float)$member['price'] > 0;

$pageTitle = "Payment History";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Payment History</h2>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'payment_required'): ?>
        <div class="alert alert-warning">
            Your payment is pending. Please complete payment to access dashboard and other member pages.
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h5 class="mb-1 fw-bold">Pay Membership Fee</h5>
                <div class="text-muted small">
                    Plan: <?php echo htmlspecialchars($member['plan_name'] ?? 'N/A'); ?> |
                    Amount: <strong>₹<?php echo number_format((float)($member['price'] ?? 0), 2); ?></strong>
                </div>
                <?php if (RAZORPAY_KEY_ID === 'rzp_test_your_key_id'): ?>
                    <div class="text-danger small mt-2">Configure Razorpay test keys in <code>config/razorpay.php</code> first.</div>
                <?php endif; ?>
            </div>
            <button
                id="payNowBtn"
                class="btn btn-primary"
                <?php echo ($canPayOnline && RAZORPAY_KEY_ID !== 'rzp_test_your_key_id') ? '' : 'disabled'; ?>
            >
                <i class="fa-solid fa-credit-card me-2"></i>Pay with Razorpay (Test)
            </button>
        </div>
    </div>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive bg-white">
                <table class="table table-hover align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th># Transaction</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-semibold text-muted">#<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($row['payment_date'])); ?></td>
                            <td class="fw-bold text-dark">₹<?php echo number_format($row['amount'], 2); ?></td>
                            <td><span class="badge bg-secondary px-2 py-1"><?php echo htmlspecialchars($row['payment_method']); ?></span></td>
                            <td>
                                <?php if (strtolower($row['status']) === 'completed'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Completed</span>
                                <?php elseif (strtolower($row['status']) === 'pending'): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1"><?php echo htmlspecialchars($row['status']); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('payNowBtn');
    if (!payBtn) return;

    payBtn.addEventListener('click', async function () {
        payBtn.disabled = true;
        const originalText = payBtn.innerHTML;
        payBtn.innerHTML = 'Processing...';

        try {
            const orderRes = await fetch('create_razorpay_order.php', { method: 'POST' });
            const orderData = await orderRes.json();

            if (!orderData.success) {
                alert(orderData.message || 'Failed to create payment order.');
                payBtn.disabled = false;
                payBtn.innerHTML = originalText;
                return;
            }

            const options = {
                key: orderData.key,
                amount: orderData.amount,
                currency: orderData.currency,
                name: 'PowerFlex Gym',
                description: 'Membership Payment (Sandbox)',
                order_id: orderData.order_id,
                prefill: {
                    name: orderData.name || '',
                    email: orderData.email || '',
                    contact: orderData.contact || ''
                },
                theme: {
                    color: '#4e73df'
                },
                handler: async function (response) {
                    const formData = new FormData();
                    formData.append('razorpay_order_id', response.razorpay_order_id || '');
                    formData.append('razorpay_payment_id', response.razorpay_payment_id || '');
                    formData.append('razorpay_signature', response.razorpay_signature || '');

                    const verifyRes = await fetch('verify_razorpay_payment.php', {
                        method: 'POST',
                        body: formData
                    });
                    const verifyData = await verifyRes.json();

                    if (verifyData.success) {
                        window.location.reload();
                    } else {
                        alert(verifyData.message || 'Payment verification failed.');
                        payBtn.disabled = false;
                        payBtn.innerHTML = originalText;
                    }
                },
                modal: {
                    ondismiss: function () {
                        payBtn.disabled = false;
                        payBtn.innerHTML = originalText;
                    }
                }
            };

            const rzp = new Razorpay(options);
            rzp.open();
        } catch (e) {
            alert('Something went wrong. Please try again.');
            payBtn.disabled = false;
            payBtn.innerHTML = originalText;
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>