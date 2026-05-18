<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';

// Dashboard statistics
$m_count = $conn->query("SELECT COUNT(*) as count FROM members")->fetch_assoc()['count'];
$t_count = $conn->query("SELECT COUNT(*) as count FROM trainers")->fetch_assoc()['count'];
$w_count = $conn->query("SELECT COUNT(*) as count FROM workout_plans")->fetch_assoc()['count'];
$d_count = $conn->query("SELECT COUNT(*) as count FROM diet_plans")->fetch_assoc()['count'];
// Optionally get revenue later, for now we will just show these 4
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<!-- Main Dashboard Content -->
<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Dashboard Overview</h2>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Members Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-primary">
                <div class="stat-content">
                    <h5 class="text-primary">Total Members</h5>
                    <h3><?php echo $m_count; ?></h3>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Trainers Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-success">
                <div class="stat-content">
                    <h5 class="text-success">Active Trainers</h5>
                    <h3><?php echo $t_count; ?></h3>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
            </div>
        </div>

        <!-- Workout Plans Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-warning">
                <div class="stat-content">
                    <h5 class="text-warning">Workout Plans</h5>
                    <h3><?php echo $w_count; ?></h3>
                </div>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>
            </div>
        </div>

        <!-- Diet Plans Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card-box border-start border-4 border-info">
                <div class="stat-content">
                    <h5 class="text-info">Diet Plans</h5>
                    <h3><?php echo $d_count; ?></h3>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="fa-solid fa-leaf"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Bar Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold">Platform Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area" style="height: 320px;">
                        <canvas id="mainChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-0 rounded-3 text-center p-4">
                <div class="mb-3">
                    <img src="../public/dumbbell.png" alt="Gym" class="img-fluid" style="max-height: 30px;">
                </div>
                <h5 class="fw-bold mb-3">Quick Management</h5>
                <div class="d-grid gap-3">
                    <a href="members.php" class="btn btn-outline-primary fw-semibold"><i class="fa-solid fa-user-plus me-2"></i> Manage Members</a>
                    <a href="trainers.php" class="btn btn-outline-success fw-semibold"><i class="fa-solid fa-plus-circle me-2"></i> Manage Trainers</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('mainChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Members', 'Trainers', 'Workout Plans', 'Diet Plans'],
            datasets: [{
                label: 'Total Count',
                data: [<?php echo $m_count; ?>, <?php echo $t_count; ?>, <?php echo $w_count; ?>, <?php echo $d_count; ?>],
                backgroundColor: [
                    'rgba(78, 115, 223, 0.8)',
                    'rgba(28, 200, 138, 0.8)',
                    'rgba(246, 194, 62, 0.8)',
                    'rgba(54, 185, 204, 0.8)'
                ],
                borderColor: [
                    'rgba(78, 115, 223, 1)',
                    'rgba(28, 200, 138, 1)',
                    'rgba(246, 194, 62, 1)',
                    'rgba(54, 185, 204, 1)'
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
                x: {
                    grid: { display: false }
                }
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

<?php include 'includes/footer.php'; ?>
