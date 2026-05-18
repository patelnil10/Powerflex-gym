<?php
$adminSessionLifetime = 86400; // 1 day in seconds
ini_set('session.gc_maxlifetime', (string)$adminSessionLifetime);
session_set_cookie_params([
    'lifetime' => $adminSessionLifetime,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
include("../config/db.php");

if(isset($_SESSION['admin'])) { header("location:index.php"); exit; }

if(isset($_POST['login'])){
    $u = mysqli_real_escape_string($conn, $_POST['username']);
    $p = md5($_POST['password']);

    $q = mysqli_query($conn,"SELECT * FROM admins WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($q)==1){
        $_SESSION['admin']=$u;
        header("location:index.php");
    } else {
        $error = "Invalid Username or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login - PowerFlex</title>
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
        max-width: 400px;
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
    <p class="text-muted text-center mb-4">Admin Panel Login</p>
    
    <?php if(isset($error)) { echo '<div class="alert alert-danger py-2">'.$error.'</div>'; } ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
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
