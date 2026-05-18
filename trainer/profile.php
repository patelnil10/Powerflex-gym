<?php
require_once __DIR__ . "/includes/auth.php";

$pageTitle = "Profile · " . htmlspecialchars($trainerRow['name']);
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">My Profile</h2>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-8 mx-auto">
            <div class="card shadow mb-4 border-0 rounded-3 text-center">
                <div class="card-body p-5">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($trainerRow['name']); ?>&background=4e73df&color=fff&size=120" class="rounded-circle mb-4 shadow-sm" alt="Profile">
                    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($trainerRow['name']); ?></h3>
                    <p class="text-muted mb-4">PowerFlex Gym Trainer</p>

                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-envelope me-2 text-primary"></i> Email Address</span>
                            <span class="fw-semibold"><?php echo htmlspecialchars($trainerRow['email']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-phone me-2 text-success"></i> Phone Number</span>
                            <span class="fw-semibold"><?php echo htmlspecialchars($trainerRow['phone'] ?? ''); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-dumbbell me-2 text-warning"></i> Specialization</span>
                            <span class="fw-semibold"><?php echo htmlspecialchars($trainerRow['specialization'] ?? ''); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-calendar-alt me-2 text-info"></i> Joined</span>
                            <span class="fw-semibold"><?php echo !empty($trainerRow['created_at']) ? date('d M Y', strtotime($trainerRow['created_at'])) : '—'; ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
