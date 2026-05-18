<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';

$pageTitle = "Payments";

$totalsQ = $conn->query("
    SELECT
        COUNT(*) AS cnt,
        COALESCE(SUM(amount), 0) AS total_amount
    FROM payments
    WHERE LOWER(status) = 'completed'
");
$totals = $totalsQ ? $totalsQ->fetch_assoc() : ['cnt' => 0, 'total_amount' => 0];

$paymentsQ = $conn->query("
    SELECT
        p.id,
        p.member_id,
        p.amount,
        p.payment_method,
        p.status,
        p.payment_date,
        m.name AS member_name,
        m.email AS member_email,
        m.phone AS member_phone
    FROM payments p
    INNER JOIN members m ON m.id = p.member_id
    ORDER BY p.payment_date DESC, p.id DESC
");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">All Member Payments</h2>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Completed payments</div>
                        <div class="h4 mb-0 fw-bold"><?php echo (int)($totals['cnt'] ?? 0); ?></div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success rounded-circle p-3">
                        <i class="fa-solid fa-receipt fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase">Total collected (completed)</div>
                        <div class="h4 mb-0 fw-bold">₹<?php echo number_format((float)($totals['total_amount'] ?? 0), 2); ?></div>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                        <i class="fa-solid fa-indian-rupee-sign fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive bg-white">
                <table class="table table-hover align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Member</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($paymentsQ && $paymentsQ->num_rows > 0):
                            while ($row = $paymentsQ->fetch_assoc()):
                        ?>
                        <tr>
                            <td class="fw-semibold text-muted">#<?php echo str_pad((string)$row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($row['member_name']); ?></div>
                                <div class="text-muted small">ID <?php echo (int)$row['member_id']; ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($row['member_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['member_phone'] ?? ''); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($row['payment_date'])); ?></td>
                            <td class="fw-bold">₹<?php echo number_format((float)$row['amount'], 2); ?></td>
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
                        <?php
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">No payments recorded yet.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
