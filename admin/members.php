<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
require_once '../config/constants.php';

$memberCountResult = $conn->query("SELECT COUNT(*) AS total FROM members");
$currentMemberCount = ($memberCountResult && ($memberCountRow = $memberCountResult->fetch_assoc()))
    ? (int)$memberCountRow['total']
    : 0;
$memberSlotsLeft = max(0, MAX_MEMBERS - $currentMemberCount);
$memberLimitReached = $currentMemberCount >= MAX_MEMBERS;

// Handle Delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM members WHERE id=$id");
    header("Location: members.php?msg=deleted");
    exit();
}

// Handle Add
if(isset($_POST['add_member'])){
    if ($memberLimitReached) {
        header("Location: members.php?msg=member_limit_reached");
        exit();
    }

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phoneRaw = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    if (!preg_match('/^[0-9]{10}$/', $phoneRaw)) {
        header("Location: members.php?msg=invalid_phone");
        exit();
    }
    $phone = $conn->real_escape_string($phoneRaw);
    $gender = $conn->real_escape_string($_POST['gender']);
    $dob = $conn->real_escape_string($_POST['dob']);
    $join_date = $conn->real_escape_string($_POST['join_date']);
    $password = md5($conn->real_escape_string($_POST['password']));
    
    $conn->query("INSERT INTO members (name, email, phone, gender, dob, join_date, password) VALUES ('$name', '$email', '$phone', '$gender', '$dob', '$join_date', '$password')");
    header("Location: members.php?msg=added");
    exit();
}

// Handle Edit
if(isset($_POST['edit_member'])){
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phoneRaw = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    if (!preg_match('/^[0-9]{10}$/', $phoneRaw)) {
        header("Location: members.php?msg=invalid_phone");
        exit();
    }
    $phone = $conn->real_escape_string($phoneRaw);
    $gender = $conn->real_escape_string($_POST['gender']);
    $dobRaw = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $dob = $conn->real_escape_string($dobRaw);
    $status = $conn->real_escape_string($_POST['status']);
    
    $dobSql = $dobRaw !== '' ? "'$dob'" : "NULL";
    $conn->query("UPDATE members SET name='$name', email='$email', phone='$phone', gender='$gender', dob=$dobSql, status='$status' WHERE id=$id");
    header("Location: members.php?msg=updated");
    exit();
}

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Manage Members</h2>
        <button class="btn btn-primary fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal" <?php echo $memberLimitReached ? 'disabled' : ''; ?>>
            <i class="fa-solid fa-plus me-2"></i> Add New Member
        </button>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <?php
        $msgKey = $_GET['msg'];
        $msgText = 'Action completed successfully!';
        $alertClass = 'success';
        if ($msgKey === 'invalid_phone') {
            $msgText = 'Phone number must be exactly 10 digits.';
            $alertClass = 'danger';
        } elseif ($msgKey === 'member_limit_reached') {
            $msgText = 'Maximum member limit reached. You can allow up to ' . MAX_MEMBERS . ' members.';
            $alertClass = 'danger';
        }
        ?>
        <div class="alert alert-<?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($msgText); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="alert alert-info bg-info bg-opacity-10 border-0 text-info">
        Capacity: <strong><?php echo (int)$currentMemberCount; ?></strong> / <strong><?php echo (int)MAX_MEMBERS; ?></strong> members
        (<?php echo (int)$memberSlotsLeft; ?> slots left).
    </div>

    <div class="card shadow mb-4 border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive bg-white">
                <table class="table table-hover align-middle datatable w-100">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>DOB</th>
                            <th>Status</th>
                            <th>Join Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = $conn->query("SELECT * FROM members ORDER BY id DESC");
                        while($row = $q->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo !empty($row['gender']) ? htmlspecialchars($row['gender']) : '—'; ?></td>
                            <td><?php echo !empty($row['dob']) ? date('d M Y', strtotime($row['dob'])) : '—'; ?></td>
                            <td>
                                <?php if($row['status'] == 'Active'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d M Y', strtotime($row['join_date'])); ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <a href="members.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this member?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="POST" action="members.php">
                                    <div class="modal-content">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold">Edit Member</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label text-muted small fw-bold">Full Name</label>
                                                <input type="text" name="name" class="form-control form-control-lg bg-light" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted small fw-bold">Email Address</label>
                                                <input type="email" name="email" class="form-control form-control-lg bg-light" value="<?php echo htmlspecialchars($row['email']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted small fw-bold">Phone Number</label>
                                                <input type="text" name="phone" class="form-control form-control-lg bg-light"
                                                       value="<?php echo htmlspecialchars($row['phone']); ?>" required
                                                       pattern="[0-9]{10}" maxlength="10">
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small fw-bold">Gender</label>
                                                    <select name="gender" class="form-select form-select-lg bg-light" required>
                                                        <option value="Male" <?php if(($row['gender'] ?? '') == 'Male') echo 'selected'; ?>>Male</option>
                                                        <option value="Female" <?php if(($row['gender'] ?? '') == 'Female') echo 'selected'; ?>>Female</option>
                                                        <option value="Other" <?php if(($row['gender'] ?? '') == 'Other') echo 'selected'; ?>>Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small fw-bold">Date of Birth</label>
                                                    <input type="date" name="dob" class="form-control form-control-lg bg-light"
                                                           max="<?php echo date('Y-m-d'); ?>"
                                                           value="<?php echo htmlspecialchars($row['dob'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-muted small fw-bold">Status</label>
                                                <select name="status" class="form-select form-select-lg bg-light">
                                                    <option value="Active" <?php if($row['status'] == 'Active') echo 'selected'; ?>>Active</option>
                                                    <option value="Inactive" <?php if($row['status'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="edit_member" class="btn btn-primary px-4">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="members.php">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Add New Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg bg-light" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-lg bg-light" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control form-control-lg bg-light" required
                                   pattern="[0-9]{10}" maxlength="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Gender</label>
                            <select name="gender" class="form-select form-select-lg bg-light" required>
                                <option value="" selected disabled>Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Date of Birth</label>
                            <input type="date" name="dob" class="form-control form-control-lg bg-light" max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Join Date</label>
                            <input type="date" name="join_date" class="form-control form-control-lg bg-light" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted small fw-bold">Password (Default: member123)</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light" value="member123" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_member" class="btn btn-primary px-4" <?php echo $memberLimitReached ? 'disabled' : ''; ?>>Add Member</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
