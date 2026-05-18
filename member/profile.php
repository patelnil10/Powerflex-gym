<?php
$requireCompletedPayment = true;
require_once __DIR__ . '/includes/auth.php';

$id = $memberId;
$row = $memberRow;

$phoneRaw = isset($row['phone']) ? trim((string) $row['phone']) : '';
$phoneDisplay = preg_match('/^[1-9][0-9]{9}$/', $phoneRaw)
    ? htmlspecialchars($phoneRaw)
    : '—';

$pageTitle = "My Profile";
include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">My Profile</h2>
    </div>

    <div class="row">
        <div class="col-xl-6 col-md-8 mx-auto">
            <div class="card shadow mb-4 border-0 rounded-3 text-center">
                <div class="card-body p-5">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['name']); ?>&background=4e73df&color=fff&size=120" class="rounded-circle mb-4 shadow-sm" alt="Profile">
                    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="text-muted mb-4">PowerFlex Gym Member</p>

                    <ul class="list-group list-group-flush text-start">
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-envelope me-2 text-primary"></i> Email Address</span>
                            <span class="fw-semibold"><?php echo htmlspecialchars($row['email']); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-phone me-2 text-success"></i> Phone Number</span>
                            <span class="fw-semibold"><?php echo $phoneDisplay; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-venus-mars me-2 text-primary"></i> Gender</span>
                            <span class="fw-semibold"><?php echo !empty($row['gender']) ? htmlspecialchars($row['gender']) : '—'; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-cake-candles me-2 text-warning"></i> Date of Birth</span>
                            <span class="fw-semibold">
                                <?php
                                if (!empty($row['dob'])) {
                                    echo date('d M Y', strtotime($row['dob']));
                                } else {
                                    echo '—';
                                }
                                ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-calendar-alt me-2 text-warning"></i> Joined</span>
                            <span class="fw-semibold"><?php echo date('d M Y', strtotime($row['join_date'])); ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                            <span class="text-muted fw-bold"><i class="fa-solid fa-circle-check me-2 text-info"></i> Account Status</span>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill"><?php echo htmlspecialchars($row['status']); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>