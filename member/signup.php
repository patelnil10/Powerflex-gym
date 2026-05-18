<?php
session_start();
include("../config/db.php");
require_once "../config/constants.php";

$error = '';
$name = '';
$email = '';
$phone = '';
$gender = '';
$dob = '';
$membershipPlan = 'Standard';
$memberCountResult = $conn->query("SELECT COUNT(*) AS total FROM members");
$currentMemberCount = ($memberCountResult && ($memberCountRow = $memberCountResult->fetch_assoc()))
    ? (int)$memberCountRow['total']
    : 0;
$memberSignupClosed = $currentMemberCount >= MAX_MEMBERS;

if (isset($_POST['signup'])) {
    if ($memberSignupClosed) {
        $error = 'Signup is currently closed because the gym member limit (' . MAX_MEMBERS . ') has been reached.';
    }

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $membershipPlan = $_POST['membership_plan'];

    $errors = [];

    if ($name === '' || strlen($name) < 3) {
        $errors[] = 'Name must be at least 3 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = 'Phone number must be exactly 10 digits.';
    } elseif (!preg_match('/^[1-9][0-9]{9}$/', $phone)) {
        $errors[] = 'Phone must be 10 digits and must start with 1–9 (cannot start with 0).';
    }

    $allowedGenders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $allowedGenders, true)) {
        $errors[] = 'Please select a valid gender.';
    }

    $dobDate = null;
    if ($dob === '') {
        $errors[] = 'Please select your date of birth.';
    } else {
        $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
        $dobErrors = DateTime::getLastErrors();
        $dobWarnCount = is_array($dobErrors) ? ($dobErrors['warning_count'] ?? 0) : 0;
        $dobErrCount = is_array($dobErrors) ? ($dobErrors['error_count'] ?? 0) : 0;
        if (!$dobDate || $dobWarnCount > 0 || $dobErrCount > 0) {
            $errors[] = 'Please enter a valid date of birth.';
        } else {
            $today = new DateTime('today');
            if ($dobDate > $today) {
                $errors[] = 'Date of birth cannot be in the future.';
            }
        }
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    $allowedPlans = ['Basic', 'Standard', 'Premium'];
    if (!in_array($membershipPlan, $allowedPlans, true)) {
        $errors[] = 'Invalid membership plan.';
    }

    if (empty($errors) && !$memberSignupClosed) {
        $emailEscaped = $conn->real_escape_string($email);
        $checkQuery = "SELECT id FROM members WHERE email='$emailEscaped' LIMIT 1";
        $checkResult = $conn->query($checkQuery);

        if ($checkResult && $checkResult->num_rows > 0) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $nameEscaped = $conn->real_escape_string($name);
            $phoneEscaped = $conn->real_escape_string($phone);
            $genderEscaped = $conn->real_escape_string($gender);
            $dobEscaped = $conn->real_escape_string($dob);
            $passwordHash = md5($password);
            $passwordEscaped = $conn->real_escape_string($passwordHash);
            $planEscaped = $conn->real_escape_string($membershipPlan);
            $joinDate = date('Y-m-d');

            // Map selected plan -> membership_plans.id (create defaults if missing)
            $planDefaults = [
                'Basic' => ['duration_months' => 1, 'price' => 999.00],
                'Standard' => ['duration_months' => 3, 'price' => 2499.00],
                'Premium' => ['duration_months' => 6, 'price' => 4499.00],
            ];

            $planId = null;
            $durationMonths = null;

            $planRes = $conn->query("SELECT id, duration_months FROM membership_plans WHERE plan_name='$planEscaped' LIMIT 1");
            if ($planRes && $planRes->num_rows === 1) {
                $planRow = $planRes->fetch_assoc();
                $planId = (int)$planRow['id'];
                $durationMonths = (int)$planRow['duration_months'];
            } else {
                $durationMonths = (int)($planDefaults[$membershipPlan]['duration_months'] ?? 1);
                $price = (float)($planDefaults[$membershipPlan]['price'] ?? 0.00);
                $desc = $conn->real_escape_string($membershipPlan . " plan");

                if ($conn->query("INSERT INTO membership_plans (plan_name, duration_months, price, description) VALUES ('$planEscaped', $durationMonths, $price, '$desc')")) {
                    $planId = (int)$conn->insert_id;
                }
            }

            $endDateSql = "NULL";
            if ($durationMonths && $durationMonths > 0) {
                try {
                    $dt = new DateTime($joinDate);
                    $dt->modify('+' . $durationMonths . ' months');
                    $endDateSql = "'" . $conn->real_escape_string($dt->format('Y-m-d')) . "'";
                } catch (Exception $e) {
                    $endDateSql = "NULL";
                }
            }

            $planIdSql = $planId ? (string)$planId : "NULL";

            $insertQuery = "
                INSERT INTO members (name, email, phone, gender, dob, plan_id, join_date, end_date, password)
                VALUES ('$nameEscaped', '$emailEscaped', '$phoneEscaped', '$genderEscaped', '$dobEscaped', $planIdSql, '$joinDate', $endDateSql, '$passwordEscaped')
            ";

            if ($conn->query($insertQuery)) {
                $newId = (int)$conn->insert_id;
                $_SESSION['member_id'] = $newId;
                header("Location: payment.php?msg=payment_required");
                exit;
            } else {
                error_log("Member signup failed: " . $conn->error);
                $errors[] = 'Could not create account. Please try again.';
            }
        }
    }

    if (!empty($errors)) {
        $error = implode(' ', $errors);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Member Sign Up - PowerFlex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 2rem 0;
        }
        .login-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.175);
            width: 100%;
            max-width: 500px;
        }
        .brand-title {
            text-align: center;
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #333;
        }
        .brand-title span { color: #4e73df; }
        .btn-login {
            background: #4e73df;
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-login:hover { background: #2e59d9; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-title">Power<span>Flex</span></div>
        <p class="text-muted text-center mb-4">Create your account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small mb-3">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="alert alert-info py-2 small mb-3">
            Capacity: <?php echo (int)$currentMemberCount; ?> / <?php echo (int)MAX_MEMBERS; ?> members.
        </div>

        <form method="POST" class="mt-2" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label small text-muted">Full name</label>
                <input type="text" class="form-control" id="name" name="name" minlength="3" required
                       value="<?php echo htmlspecialchars($name); ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label small text-muted">Email</label>
                <input type="email" class="form-control" id="email" name="email" required
                       value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label small text-muted">Phone (10 digits)</label>
                <input type="text" class="form-control" id="phone" name="phone" required
                       pattern="[1-9][0-9]{9}" maxlength="10" inputmode="numeric" title="10 digits; first digit 1–9 (not 0)"
                       value="<?php echo htmlspecialchars($phone); ?>">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="gender" class="form-label small text-muted">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="" <?php if ($gender === '') echo 'selected'; ?> disabled>Select</option>
                            <option value="Male" <?php if ($gender === 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if ($gender === 'Female') echo 'selected'; ?>>Female</option>
                            <option value="Other" <?php if ($gender === 'Other') echo 'selected'; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="dob" class="form-label small text-muted">Date of birth</label>
                        <input type="date" class="form-control" id="dob" name="dob" required
                               max="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo htmlspecialchars($dob); ?>">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="membership_plan" class="form-label small text-muted">Membership plan</label>
                <select class="form-select" id="membership_plan" name="membership_plan" required>
                    <option value="Basic" <?php if ($membershipPlan === 'Basic') echo 'selected'; ?>>Basic</option>
                    <option value="Standard" <?php if ($membershipPlan === 'Standard') echo 'selected'; ?>>Standard</option>
                    <option value="Premium" <?php if ($membershipPlan === 'Premium') echo 'selected'; ?>>Premium</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label small text-muted">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label small text-muted">Confirm password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>
                </div>
            </div>
            <button type="submit" name="signup" class="btn btn-primary w-100 btn-login mt-2" <?php echo $memberSignupClosed ? 'disabled' : ''; ?>>
                Create account
            </button>
        </form>

        <p class="small text-muted mt-3 mb-0 text-center">
            Already have an account?
            <a href="login.php" class="text-primary text-decoration-none fw-semibold">Sign in</a>
        </p>
    </div>
</body>
</html>

