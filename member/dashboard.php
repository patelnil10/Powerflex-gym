<?php
$requireCompletedPayment = true;
require_once __DIR__ . '/includes/auth.php';

$id = $memberId;
$row = $memberRow;

$pageTitle = "Dashboard · " . htmlspecialchars($row['name']);
include 'includes/header.php';
include 'includes/sidebar.php';

// Prepare data for dashboard
// We need to check if there are any diet plans or workout plans assigned
$workout_result = $conn->query("SELECT COUNT(*) AS count FROM workout_plans WHERE member_id=$id");
$workout_count = $workout_result->fetch_assoc()['count'];

$diet_result = $conn->query("SELECT COUNT(*) AS count FROM diet_plans WHERE member_id=$id");
$diet_count = $diet_result->fetch_assoc()['count'];

$membership_plan = "N/A";
if ($row['plan_id']) {
    $plan_id = intval($row['plan_id']);
    $plan_result = $conn->query("SELECT plan_name FROM membership_plans WHERE id=$plan_id");
    if ($plan_result && $plan_result->num_rows > 0) {
        $membership_plan = $plan_result->fetch_assoc()['plan_name'];
    }
}
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Dashboard Overview</h2>
    </div>

    <!-- Overview Cards -->
    <div class="row">
        <!-- Membership Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-primary">
                <div class="stat-content">
                    <h5 class="text-primary">Current Plan</h5>
                    <h3 class="fs-4"><?php echo htmlspecialchars($membership_plan); ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-id-card"></i>
                </div>
            </div>
        </div>

        <!-- Workout Plan Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-warning">
                <div class="stat-content">
                    <h5 class="text-warning">Workout Plans</h5>
                    <h3 class="fs-4"><?php echo $workout_count > 0 ? "Active ($workout_count)" : "None"; ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
            </div>
        </div>

        <!-- Diet Plan Card -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-success">
                <div class="stat-content">
                    <h5 class="text-success">Diet Plans</h5>
                    <h3 class="fs-4"><?php echo $diet_count > 0 ? "Active ($diet_count)" : "None"; ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-apple-whole"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Section and Links -->
    <div class="row">
        <!-- Welcome Card -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold">Welcome, <?php echo htmlspecialchars($row['name']); ?>!</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Here’s your personalized member hub. Jump into your workout, review your diet plan,
                        or keep an eye on your membership and payments in one place.
                    </p>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2">Check-in</span>
                                <div class="fw-bold text-dark">Join Date</div>
                                <div class="text-muted"><?php echo date('F j, Y', strtotime($row['join_date'])); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3 border rounded bg-light">
                                <span class="badge bg-success bg-opacity-10 text-success mb-2">Status</span>
                                <div class="fw-bold text-dark">Account Status</div>
                                <div class="text-muted"><?php echo htmlspecialchars($row['status']); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold">Quick Links</h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="profile.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                                    <i class="fa-solid fa-user fa-fw"></i>
                                </div>
                                <span class="fw-semibold">My Profile</span>
                            </div>
                            <i class="fa-solid fa-chevron-right text-muted small"></i>
                        </a>
                        <a href="membership.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3">
                                    <i class="fa-solid fa-id-card fa-fw"></i>
                                </div>
                                <span class="fw-semibold">Plan Details</span>
                            </div>
                            <i class="fa-solid fa-chevron-right text-muted small"></i>
                        </a>
                        <a href="workout.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-0 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                                    <i class="fa-solid fa-dumbbell fa-fw"></i>
                                </div>
                                <span class="fw-semibold">Daily Routine</span>
                            </div>
                            <i class="fa-solid fa-chevron-right text-muted small"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>