<?php
$requireCompletedPayment = true;
require_once __DIR__ . '/includes/auth.php';

$id = $memberId;
$result = $conn->query("SELECT workout_details FROM workout_plans WHERE member_id=$id ORDER BY created_at DESC LIMIT 1");
$row = $result->fetch_assoc();

$pageTitle = "My Workout Plan";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Workout Plan</h2>
    </div>

    <div class="row">
        <div class="col-xl-8 mx-auto">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white border-bottom-0 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold"><i class="fa-solid fa-dumbbell me-2"></i> Current Routine</h6>
                    <span class="badge bg-warning px-3 py-2 rounded-pill text-dark">Active</span>
                </div>
                <div class="card-body">
                    <?php if ($row && !empty($row['workout_details'])): ?>
                        <div class="alert alert-info bg-info bg-opacity-10 border-0 text-info px-4 py-3 rounded-3 mb-4">
                            <i class="fa-solid fa-circle-info me-2"></i> Follow this routine carefully. Contact your trainer for any modifications.
                        </div>
                        <div class="p-4 bg-light rounded-3 border">
                            <pre class="mb-0" style="white-space: pre-wrap; font-family: 'Inter', sans-serif; font-size: 1.05rem; line-height: 1.6;"><?php echo htmlspecialchars($row['workout_details']); ?></pre>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <div class="display-1 text-muted opacity-25 mb-3"><i class="fa-solid fa-clipboard-question"></i></div>
                            <h4 class="fw-bold text-gray-800">No Workout Plan Assigned</h4>
                            <p class="text-muted">You do not have a workout plan assigned yet. Once your trainer assigns a routine, it will appear here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>