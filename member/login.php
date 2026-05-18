<?php
session_start();
include("../config/db.php");

$loginError = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $loginError = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $loginError = 'Password must be at least 6 characters.';
    } else {
        $emailEscaped = $conn->real_escape_string($email);
        $passwordEscaped = $conn->real_escape_string($password);
        $passwordHash = md5($password);
        $passwordHashEscaped = $conn->real_escape_string($passwordHash);

        // Support both legacy plaintext passwords and md5 hashed passwords
        $query = "SELECT id FROM members WHERE email='$emailEscaped' AND (password='$passwordEscaped' OR password='$passwordHashEscaped') LIMIT 1";
        $result = $conn->query($query);

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $memberId = (int)$row['id'];
            $_SESSION['member_id'] = $memberId;

            $paymentQuery = "
                SELECT COUNT(*) AS total
                FROM payments
                WHERE member_id = $memberId
                  AND LOWER(status) = 'completed'
            ";
            $paymentResult = $conn->query($paymentQuery);
            $hasCompletedPayment = false;
            if ($paymentResult && ($paymentRow = $paymentResult->fetch_assoc())) {
                $hasCompletedPayment = ((int)$paymentRow['total']) > 0;
            }

            if ($hasCompletedPayment) {
                header("Location: dashboard.php");
            } else {
                header("Location: payment.php?msg=payment_required");
            }
            exit;
        } else {
            $loginError = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Member Login - PowerFlex</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: #fff;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0,0,0,0.175);
            width: 100%;
            max-width: 420px;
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
        <p class="text-muted text-center mb-4">Member Portal Login</p>

        <?php if ($loginError): ?>
            <div class="alert alert-danger py-2 small"><?php echo htmlspecialchars($loginError); ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required minlength="6">
            </div>
            <button name="login" class="btn btn-primary w-100 btn-login">Sign In</button>
        </form>
        
        <p class="small text-muted mt-3 mb-0 text-center">
            New here?
            <a href="signup.php" class="text-primary text-decoration-none fw-semibold">Create an account</a>
        </p>
    </div>
</body>
</html>