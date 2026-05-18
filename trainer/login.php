<?php
session_start();
require_once "../config/db.php";

if (isset($_SESSION['trainer_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password === '') {
        $error = "Please enter your password.";
    } else {
        $emailEscaped = $conn->real_escape_string($email);
        $passwordHash = md5($password);

        $q = $conn->query("SELECT id, name FROM trainers WHERE email='$emailEscaped' AND password='$passwordHash' LIMIT 1");
        if ($q && $q->num_rows === 1) {
            $trainer = $q->fetch_assoc();
            $_SESSION['trainer_id'] = (int)$trainer['id'];
            header("Location: dashboard.php");
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trainer Login - PowerFlex</title>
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
        <p class="text-muted text-center mb-4">Trainer Portal Login</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>
            <button name="login" class="btn btn-primary w-100 btn-login">Login</button>
        </form>
    </div>
</body>
</html>
