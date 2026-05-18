<?php
require_once __DIR__ . "/includes/auth.php";

$error = '';
$success = '';

if (isset($_POST['create_diet'])) {
    $memberId = intval($_POST['member_id'] ?? 0);
    $planName = trim($_POST['plan_name'] ?? '');
    $details = trim($_POST['diet_details'] ?? '');

    if ($memberId <= 0) {
        $error = "Please select a member.";
    } elseif ($details === '') {
        $error = "Diet details are required.";
    } else {
        $assignedCheck = $conn->query("SELECT 1 FROM trainer_member_assignments WHERE trainer_id=$trainerId AND member_id=$memberId LIMIT 1");
        if (!$assignedCheck || $assignedCheck->num_rows !== 1) {
            $error = "You can only create plans for members assigned to you.";
        } else {
            $planNameEscaped = $conn->real_escape_string($planName);
            $detailsEscaped = $conn->real_escape_string($details);
            $conn->query("INSERT INTO diet_plans (member_id, trainer_id, plan_name, diet_details, created_by) VALUES ($memberId, $trainerId, '$planNameEscaped', '$detailsEscaped', 'Trainer')");
            $success = "Diet plan created successfully.";
        }
    }
}

$pageTitle = "Diet Plans · " . htmlspecialchars($trainerRow['name']);
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/sidebar.php";

$membersQ = $conn->query("
    SELECT m.id, m.name, m.email
    FROM trainer_member_assignments a
    INNER JOIN members m ON m.id = a.member_id
    WHERE a.trainer_id = $trainerId
    ORDER BY m.name ASC
");
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Diet Plans</h2>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-xl-5">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-success fw-bold"><i class="fa-solid fa-plus me-2"></i> Create Diet Plan</h6>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Member</label>
                            <select class="form-select bg-light" name="member_id" required>
                                <option value="">Select member...</option>
                                <?php if ($membersQ): while ($m = $membersQ->fetch_assoc()): ?>
                                    <option value="<?php echo (int)$m['id']; ?>">
                                        <?php echo htmlspecialchars($m['name']); ?> (<?php echo htmlspecialchars($m['email']); ?>)
                                    </option>
                                <?php endwhile; endif; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Plan Name (optional)</label>
                            <input type="text" class="form-control bg-light" name="plan_name" placeholder="e.g., Lean Cut">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Diet Details</label>
                            <textarea class="form-control bg-light" name="diet_details" rows="8" placeholder="Breakfast: ...&#10;Lunch: ...&#10;Dinner: ..." required></textarea>
                        </div>
                        <button type="submit" name="create_diet" class="btn btn-success fw-semibold w-100">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Save Plan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold"><i class="fa-solid fa-list me-2"></i> Recent Diet Plans</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive bg-white">
                        <table class="table table-hover align-middle datatable w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>Member</th>
                                    <th>Plan</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $plansQ = $conn->query("
                                    SELECT dp.id, dp.plan_name, dp.created_at, dp.created_by, m.name AS member_name, m.email AS member_email
                                    FROM diet_plans dp
                                    INNER JOIN members m ON m.id = dp.member_id
                                    WHERE dp.trainer_id = $trainerId
                                    ORDER BY dp.created_at DESC, dp.id DESC
                                ");
                                while ($plansQ && ($p = $plansQ->fetch_assoc())):
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($p['member_name']); ?></div>
                                        <div class="text-muted small"><?php echo htmlspecialchars($p['member_email']); ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($p['plan_name'])): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 mb-1 d-inline-block">
                                                <?php echo htmlspecialchars($p['plan_name']); ?>
                                            </span>
                                            <br>
                                        <?php endif; ?>
                                        <?php if (($p['created_by'] ?? 'Trainer') === 'Trainer'): ?>
                                            <span class="badge bg-secondary px-2 py-1"><i class="fa-solid fa-user-tie me-1"></i> Added by You</span>
                                        <?php else: ?>
                                            <span class="badge bg-primary px-2 py-1"><i class="fa-solid fa-user me-1"></i> Added by Member</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo !empty($p['created_at']) ? date('d M Y, h:i A', strtotime($p['created_at'])) : '—'; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
