<?php
require_once __DIR__ . "/includes/auth.php";

$pageTitle = "My Members · " . htmlspecialchars($trainerRow['name']);
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">My Members</h2>
    </div>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive bg-white">
                <table class="table table-hover align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Member</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Assigned</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = $conn->query("
                            SELECT m.*, a.assigned_date
                            FROM trainer_member_assignments a
                            INNER JOIN members m ON m.id = a.member_id
                            WHERE a.trainer_id = $trainerId
                            ORDER BY a.assigned_date DESC, m.id DESC
                        ");
                        while ($q && ($row = $q->fetch_assoc())):
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                        <div class="text-muted small">#<?php echo (int)$row['id']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone'] ?? ''); ?></td>
                            <td>
                                <?php if (($row['status'] ?? '') === 'Active'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo !empty($row['assigned_date']) ? date('d M Y', strtotime($row['assigned_date'])) : '—'; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
