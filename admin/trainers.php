<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/db.php';
require_once '../config/constants.php';

$trainerCountResult = $conn->query("SELECT COUNT(*) AS total FROM trainers");
$currentTrainerCount = ($trainerCountResult && ($trainerCountRow = $trainerCountResult->fetch_assoc()))
    ? (int)$trainerCountRow['total']
    : 0;
$trainerSlotsLeft = max(0, MAX_TRAINERS - $currentTrainerCount);
$trainerLimitReached = $currentTrainerCount >= MAX_TRAINERS;

// Handle Delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM trainers WHERE id=$id");
    header("Location: trainers.php?msg=deleted");
    exit();
}

// Handle Add
if(isset($_POST['add_trainer'])){
    if ($trainerLimitReached) {
        header("Location: trainers.php?msg=trainer_limit_reached");
        exit();
    }

    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phoneRaw = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    if (!preg_match('/^[0-9]{10}$/', $phoneRaw)) {
        header("Location: trainers.php?msg=invalid_phone");
        exit();
    }
    $phone = $conn->real_escape_string($phoneRaw);
    $specialization = $conn->real_escape_string($_POST['specialization']);
    $password = md5($conn->real_escape_string($_POST['password']));
    
    $conn->query("INSERT INTO trainers (name, email, phone, specialization, password) VALUES ('$name', '$email', '$phone', '$specialization', '$password')");
    header("Location: trainers.php?msg=added");
    exit();
}

// Handle Edit
if(isset($_POST['edit_trainer'])){
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phoneRaw = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    if (!preg_match('/^[0-9]{10}$/', $phoneRaw)) {
        header("Location: trainers.php?msg=invalid_phone");
        exit();
    }
    $phone = $conn->real_escape_string($phoneRaw);
    $specialization = $conn->real_escape_string($_POST['specialization']);
    
    $conn->query("UPDATE trainers SET name='$name', email='$email', phone='$phone', specialization='$specialization' WHERE id=$id");
    header("Location: trainers.php?msg=updated");
    exit();
}

include("includes/header.php");
include("includes/sidebar.php");
?>

<div class="main-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h3 mb-0 text-gray-800 fw-bold">Manage Trainers</h2>
        <button class="btn btn-success fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#addTrainerModal" <?php echo $trainerLimitReached ? 'disabled' : ''; ?>>
            <i class="fa-solid fa-plus me-2"></i> Add New Trainer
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
        } elseif ($msgKey === 'trainer_limit_reached') {
            $msgText = 'Maximum trainer limit reached. You can allow up to ' . MAX_TRAINERS . ' trainers.';
            $alertClass = 'danger';
        }
        ?>
        <div class="alert alert-<?php echo $alertClass; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($msgText); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="alert alert-info bg-info bg-opacity-10 border-0 text-info">
        Capacity: <strong><?php echo (int)$currentTrainerCount; ?></strong> / <strong><?php echo (int)MAX_TRAINERS; ?></strong> trainers
        (<?php echo (int)$trainerSlotsLeft; ?> slots left).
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
                            <th>Specialization</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = $conn->query("SELECT * FROM trainers ORDER BY id DESC");
                        while($row = $q->fetch_assoc()):
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar me-3 bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['name']); ?></h6>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><span class="badge bg-secondary px-2 py-1"><?php echo htmlspecialchars($row['specialization'] ?? 'General'); ?></span></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <a href="trainers.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this trainer?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Edit Modal (Placed safely outside tr) -->
                        <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="POST" action="trainers.php">
                                    <div class="modal-content">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold">Edit Trainer</h5>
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
                                            <div class="mb-3">
                                                <label class="form-label text-muted small fw-bold">Specialization</label>
                                                <input type="text" name="specialization" class="form-control form-control-lg bg-light" value="<?php echo htmlspecialchars($row['specialization'] ?? ''); ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="edit_trainer" class="btn btn-success px-4">Save Changes</button>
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
<div class="modal fade" id="addTrainerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="trainers.php">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Add New Trainer</h5>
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
                            <label class="form-label text-muted small fw-bold">Specialization</label>
                            <input type="text" name="specialization" class="form-control form-control-lg bg-light" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label text-muted small fw-bold">Password (Default: trainer123)</label>
                            <input type="password" name="password" class="form-control form-control-lg bg-light" value="trainer123" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_trainer" class="btn btn-success px-4" <?php echo $trainerLimitReached ? 'disabled' : ''; ?>>Add Trainer</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
