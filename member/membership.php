<?php
$requireCompletedPayment = true;
require_once __DIR__ . '/includes/auth.php';

$id = $memberId;
$result = $conn->query("SELECT plan_id, join_date FROM members WHERE id=$id");
$row = $result->fetch_assoc();

$membership_plan = "N/A";
$plan_price = 0;
$plan_duration = 0;

if ($row['plan_id']) {
    $plan_id = intval($row['plan_id']);
    $plan_result = $conn->query("SELECT plan_name, price, duration_months FROM membership_plans WHERE id=$plan_id");
    if ($plan_result && $plan_result->num_rows > 0) {
        $plan_data = $plan_result->fetch_assoc();
        $membership_plan = $plan_data['plan_name'];
        $plan_price = $plan_data['price'];
        $plan_duration = $plan_data['duration_months'];
    }
}

$pageTitle = "Membership Details";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Membership Plan</h2>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-8 mx-auto">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold">Plan Details</h6>
                    <span class="badge bg-primary px-3 py-2 rounded-pill"><?php echo htmlspecialchars($membership_plan); ?></span>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Here is the detailed summary of your current subscription plan and billing cycle overview.</p>
                    
                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold">Subscription Plan</span>
                            <span class="fw-semibold"><?php echo htmlspecialchars($membership_plan); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold">Duration</span>
                            <span class="fw-semibold"><?php echo $plan_duration > 0 ? $plan_duration . " Months" : "N/A"; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold">Price</span>
                            <span class="fw-semibold">₹<?php echo number_format($plan_price, 2); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold">Join Date</span>
                            <span class="fw-semibold"><?php echo date('d F Y', strtotime($row['join_date'])); ?></span>
                        </li>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>