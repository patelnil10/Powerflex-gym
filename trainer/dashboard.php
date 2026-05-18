<?php
require_once __DIR__ . "/includes/auth.php";

$assignedRes = $conn->query("SELECT COUNT(*) AS count FROM trainer_member_assignments WHERE trainer_id=$trainerId");
$assignedCount = $assignedRes ? (int)($assignedRes->fetch_assoc()['count'] ?? 0) : 0;

$workoutRes = $conn->query("SELECT COUNT(*) AS count FROM workout_plans WHERE trainer_id=$trainerId");
$workoutCount = $workoutRes ? (int)($workoutRes->fetch_assoc()['count'] ?? 0) : 0;

$dietRes = $conn->query("SELECT COUNT(*) AS count FROM diet_plans WHERE trainer_id=$trainerId");
$dietCount = $dietRes ? (int)($dietRes->fetch_assoc()['count'] ?? 0) : 0;

$pageTitle = "Dashboard · " . htmlspecialchars($trainerRow['name']);
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Dashboard Overview</h2>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-primary">
                <div class="stat-content">
                    <h5 class="text-primary">Assigned Members</h5>
                    <h3><?php echo (int)$assignedCount; ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-warning">
                <div class="stat-content">
                    <h5 class="text-warning">Workout Plans</h5>
                    <h3><?php echo (int)$workoutCount; ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-success">
                <div class="stat-content">
                    <h5 class="text-success">Diet Plans</h5>
                    <h3><?php echo (int)$dietCount; ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-apple-whole"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold">Your Activity</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="trainerChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-0 rounded-3 text-center p-4">
                <div class="mb-3">
                    <img src="../public/trainer.png" alt="Trainer" class="img-fluid" style="max-height: 40px;">
                </div>
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <div class="d-grid gap-3">
                    <a href="workout_plans.php" class="btn btn-outline-warning fw-semibold"><i class="fa-solid fa-dumbbell me-2"></i> Create Workout Plan</a>
                    <a href="diet_plans.php" class="btn btn-outline-success fw-semibold"><i class="fa-solid fa-apple-whole me-2"></i> Create Diet Plan</a>
                    <a href="members.php" class="btn btn-outline-primary fw-semibold"><i class="fa-solid fa-users me-2"></i> View Members</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('trainerChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Members', 'Workout Plans', 'Diet Plans'],
            datasets: [{
                label: 'Total Count',
                data: [<?php echo (int)$assignedCount; ?>, <?php echo (int)$workoutCount; ?>, <?php echo (int)$dietCount; ?>],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.8)',
                    'rgba(246, 194, 62, 0.8)',
                    'rgba(28, 200, 138, 0.8)'
                ],
                borderColor: [
                    'rgba(78, 115, 223, 1)',
                    'rgba(246, 194, 62, 1)',
                    'rgba(28, 200, 138, 1)'
                ],
                borderWidth: 1,
                borderRadius: 5,
                barPercentage: 0.6
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [2], color: "#e3e6f0" },
                    ticks: { precision: 0 }
                },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    bodyColor: "#858796",
                    titleColor: '#6e707e',
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 10,
                    displayColors: false
                }
            }
        }
    });
});
</script>

<?php include __DIR__ . "/includes/footer.php"; ?>
