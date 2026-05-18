<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
require_once '../config/constants.php';

$trainerLoadMap = [];
$trainerLoadQ = $conn->query("SELECT trainer_id, COUNT(*) AS total FROM trainer_member_assignments GROUP BY trainer_id");
while ($trainerLoadQ && ($loadRow = $trainerLoadQ->fetch_assoc())) {
    $trainerLoadMap[(int)$loadRow['trainer_id']] = (int)$loadRow['total'];
}

// Handle Delete assignment
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM trainer_member_assignments WHERE id=$id");
    header("Location: assignments.php?msg=deleted");
    exit();
}

// Handle Assign / Reassign member to trainer
if (isset($_POST['assign_member'])) {
    $trainerId = intval($_POST['trainer_id'] ?? 0);
    $memberId = intval($_POST['member_id'] ?? 0);
    $assignedDate = $conn->real_escape_string($_POST['assigned_date'] ?? date('Y-m-d'));

    if ($trainerId > 0 && $memberId > 0) {
        $existingAssignmentQ = $conn->query("SELECT trainer_id FROM trainer_member_assignments WHERE member_id = $memberId LIMIT 1");
        $existingTrainerId = null;
        if ($existingAssignmentQ && ($existingAssignment = $existingAssignmentQ->fetch_assoc())) {
            $existingTrainerId = (int)$existingAssignment['trainer_id'];
        }

        $selectedTrainerLoad = isset($trainerLoadMap[$trainerId]) ? (int)$trainerLoadMap[$trainerId] : 0;
        $willIncreaseLoad = ($existingTrainerId === null || $existingTrainerId !== $trainerId);
        if ($willIncreaseLoad && $selectedTrainerLoad >= MAX_MEMBERS_PER_TRAINER) {
            header("Location: assignments.php?msg=trainer_capacity_full");
            exit();
        }

        if ($conn->query("
            INSERT INTO trainer_member_assignments (trainer_id, member_id, assigned_date)
            VALUES ($trainerId, $memberId, '$assignedDate')
            ON DUPLICATE KEY UPDATE trainer_id = VALUES(trainer_id), assigned_date = VALUES(assigned_date)
        ")) {
            header("Location: assignments.php?msg=saved");
            exit();
        }

        header("Location: assignments.php?msg=error");
        exit();
    }
}

$pageTitle = "Trainer Assignments";
include("includes/header.php");
include("includes/sidebar.php");

$hasTrainerCapacity = false;
$trainersQ = $conn->query("SELECT id, name, email FROM trainers ORDER BY name ASC");
$membersQ = $conn->query("SELECT id, name, email FROM members ORDER BY name ASC");
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Trainer Assignments</h2>
        <button class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#assignModal">
            <i class="fa-solid fa-link me-2"></i> Assign Member
        </button>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <?php
        $msgKey = $_GET['msg'];
        $msgText = 'Action completed successfully!';
        $alertClass = 'success';
        if ($msgKey === 'trainer_capacity_full') {
            $msgText = 'Selected trainer has reached maximum capacity (' . MAX_MEMBERS_PER_TRAINER . ' members).';
            $alertClass = 'danger';
        } elseif ($msgKey === 'error') {
            $msgText = 'Could not save assignment. Please try again.';
            $alertClass = 'danger';
        }
        ?>
        <div class="alert alert-<?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($msgText); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="alert alert-info bg-info bg-opacity-10 border-0 text-info">
        Each trainer can have up to <strong><?php echo (int)MAX_MEMBERS_PER_TRAINER; ?></strong> members.
    </div>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive bg-white">
                <table class="table table-hover align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Trainer</th>
                            <th>Member</th>
                            <th>Assigned</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = $conn->query("
                            SELECT a.id, a.assigned_date,
                                   t.name AS trainer_name, t.email AS trainer_email,
                                   m.name AS member_name, m.email AS member_email
                            FROM trainer_member_assignments a
                            INNER JOIN trainers t ON t.id = a.trainer_id
                            INNER JOIN members m ON m.id = a.member_id
                            ORDER BY a.assigned_date DESC, a.id DESC
                        ");
                        while ($q && ($row = $q->fetch_assoc())):
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($row['trainer_name']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($row['trainer_email']); ?></div>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($row['member_name']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($row['member_email']); ?></div>
                            </td>
                            <td><?php echo !empty($row['assigned_date']) ? date('d M Y', strtotime($row['assigned_date'])) : '—'; ?></td>
                            <td class="text-end">
                                <a href="assignments.php?delete=<?php echo (int)$row['id']; ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Remove this assignment?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Assign Modal -->
<div class="modal fade" id="assignModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="assignments.php">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Assign Member to Trainer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Trainer</label>
                        <select name="trainer_id" class="form-select form-select-lg bg-light" required>
                            <option value="">Select trainer...</option>
                            <?php if ($trainersQ): while ($t = $trainersQ->fetch_assoc()): ?>
                                <?php
                                $trainerOptionId = (int)$t['id'];
                                $trainerLoad = isset($trainerLoadMap[$trainerOptionId]) ? (int)$trainerLoadMap[$trainerOptionId] : 0;
                                $isFull = $trainerLoad >= MAX_MEMBERS_PER_TRAINER;
                                if (!$isFull) {
                                    $hasTrainerCapacity = true;
                                }
                                ?>
                                <option value="<?php echo $trainerOptionId; ?>" <?php echo $isFull ? 'disabled' : ''; ?>>
                                    <?php echo htmlspecialchars($t['name']); ?> (<?php echo htmlspecialchars($t['email']); ?>)
                                    - <?php echo $trainerLoad; ?>/<?php echo (int)MAX_MEMBERS_PER_TRAINER; ?><?php echo $isFull ? ' (Full)' : ''; ?>
                                </option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Member</label>
                        <select name="member_id" class="form-select form-select-lg bg-light" required>
                            <option value="">Select member...</option>
                            <?php if ($membersQ): while ($m = $membersQ->fetch_assoc()): ?>
                                <option value="<?php echo (int)$m['id']; ?>">
                                    <?php echo htmlspecialchars($m['name']); ?> (<?php echo htmlspecialchars($m['email']); ?>)
                                </option>
                            <?php endwhile; endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Assigned Date</label>
                        <input type="date" name="assigned_date" class="form-control form-control-lg bg-light" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="alert alert-info bg-info bg-opacity-10 border-0 text-info mb-0">
                        If the member is already assigned, this will reassign them to the selected trainer. Trainers marked Full cannot receive new members.
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="assign_member" class="btn btn-primary px-4" <?php echo $hasTrainerCapacity ? '' : 'disabled'; ?>>Save</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

