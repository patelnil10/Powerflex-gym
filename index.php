<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PowerFlex Gym - Welcome</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #224abe;
            --secondary: #1cc88a;
            --dark-bg: #0b0f19;
            --card-bg: rgba(255, 255, 255, 0.05);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--dark-bg);
            color: #f8f9fc;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6, .brand-text {
            font-family: 'Oswald', sans-serif;
            text-transform: uppercase;
        }

        /* Navbar Styling */
        .navbar {
            background-color: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1.2rem 0;
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-size: 2rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand span {
            color: var(--primary);
        }
        .nav-link {
            color: #d1d5db !important;
            font-weight: 500;
            font-size: 1.05rem;
            margin: 0 12px;
            transition: 0.3s ease;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            background: var(--primary);
            bottom: -5px;
            left: 0;
            transition: 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }

        /* Buttons */
        .btn-custom {
            padding: 0.8rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            border: none;
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.4);
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.6);
            color: #fff;
        }
        .btn-outline-custom {
            background-color: transparent;
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }
        .btn-outline-custom:hover {
            background-color: #fff;
            color: var(--dark-bg);
            border-color: #fff;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(11, 15, 25, 0.85), rgba(11, 15, 25, 0.95)), 
                        url('https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=1470&auto=format&fit=crop') center/cover no-repeat fixed;
            position: relative;
        }
        .hero-content {
            padding-top: 100px;
            z-index: 2;
        }
        .hero-title {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease;
        }
        .hero-title span {
            color: var(--primary);
            position: relative;
            display: inline-block;
        }
        .hero-subtitle {
            font-size: 1.25rem;
            color: #adb5bd;
            margin-bottom: 40px;
            font-weight: 300;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeInUp 1s ease 0.2s;
            animation-fill-mode: both;
        }
        .hero-actions {
            animation: fadeInUp 1s ease 0.4s;
            animation-fill-mode: both;
        }

        /* Portals Section */
        .portals-section {
            padding: 100px 0;
            position: relative;
            background: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-header h2 {
            font-size: 3.5rem;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        .section-header h2::after {
            content: '';
            position: absolute;
            width: 50%;
            height: 4px;
            background: var(--primary);
            bottom: -10px;
            left: 25%;
            border-radius: 2px;
        }
        .section-header p {
            color: #9ca3af;
            font-size: 1.15rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Portal Cards */
        .portal-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 50px 40px;
            text-align: center;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(10px);
        }
        .portal-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(180deg, rgba(78, 115, 223, 0.15) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .portal-card:hover {
            transform: translateY(-15px);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .portal-card:hover::before {
            opacity: 1;
        }
        
        .portal-icon-wrapper {
            width: 90px;
            height: 90px;
            background: rgba(78, 115, 223, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            position: relative;
            z-index: 1;
            transition: all 0.4s ease;
        }
        .portal-icon-wrapper i {
            font-size: 2.5rem;
            color: var(--primary);
            transition: all 0.4s ease;
        }
        .portal-card:hover .portal-icon-wrapper {
            background: var(--primary);
            transform: scale(1.1);
            box-shadow: 0 10px 25px rgba(78, 115, 223, 0.5);
        }
        .portal-card:hover .portal-icon-wrapper i {
            color: #fff;
        }

        .portal-title {
            font-size: 2rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .portal-desc {
            color: #a1a1aa;
            margin-bottom: 35px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }
        
        .portal-link {
            text-decoration: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        .portal-card:hover .portal-link {
            background: var(--primary);
        }
        .portal-link i {
            transition: transform 0.3s ease;
        }
        .portal-card:hover .portal-link i {
            transform: translateX(5px);
        }

        /* Footer */
        .footer {
            background-color: #070a11;
            padding: 60px 0 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        .footer-brand {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: inline-block;
        }
        .footer-brand span {
            color: var(--primary);
        }
        .social-links {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin: 30px 0;
        }
        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .social-link:hover {
            background: var(--primary);
            transform: translateY(-5px);
            color: #fff;
        }
        .copyright {
            color: #6b7280;
            font-size: 0.95rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 30px;
            margin-top: 30px;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 991px) {
            .hero-title { font-size: 3.5rem; }
            .navbar { background-color: rgba(11, 15, 25, 0.98); }
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.5rem; }
            .hero-subtitle { font-size: 1.1rem; }
            .section-header h2 { font-size: 2.5rem; }
            .portal-card { padding: 40px 30px; }
        }
    </style>
</head>
<body>

    <!-- Sticky Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand brand-text" href="#">
                <i class="fas fa-dumbbell text-primary" style="color: var(--primary) !important;"></i> 
                Power<span>Flex</span>
            </a>
            <button class="navbar-toggler navbar-dark text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <i class="fas fa-bars fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#portals">Portals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <a href="member/login.php" class="btn btn-outline-custom rounded-pill px-4">Sign In</a>
                    <a href="member/signup.php" class="btn btn-primary-custom rounded-pill px-4">Join Now</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Area -->
    <section id="hero" class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 hero-content">
                    <span class="badge bg-primary bg-opacity-25 text-primary mb-4 px-4 py-2 rounded-pill border border-primary fs-6">
                        <i class="fas fa-bolt me-2"></i>Empower Your Journey
                    </span>
                    <h1 class="hero-title">Push Your Limits<br>Achieve <span>Greatness</span></h1>
                    <p class="hero-subtitle">Welcome to the PowerFlex Gym management portal. A centralized hub for our community, offering dedicated access points for our members, expert trainers, and administrative staff.</p>
                    
                    <div class="hero-actions d-flex justify-content-center gap-3 flex-wrap mt-5">
                        <a href="#portals" class="btn btn-primary-custom btn-custom">
                            Access Portals <i class="fas fa-arrow-down"></i>
                        </a>
                        <a href="member/signup.php" class="btn btn-outline-custom btn-custom">
                            Become a Member <i class="fas fa-user-plus"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Unified Portals Hub -->
    <section id="portals" class="portals-section">
        <div class="container">
            <div class="section-header">
                <h2>System <span>Portals</span></h2>
                <p>Select your designated portal below to securely log into your account and access personalized features and dashboard.</p>
            </div>
            
            <div class="row g-4 pt-4 justify-content-center">
                <!-- Member Login -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card">
                        <div class="portal-icon-wrapper">
                            <i class="fas fa-user"></i>
                        </div>
                        <h3 class="portal-title">Member</h3>
                        <p class="portal-desc">View your workout schedules, diet plans, membership status, and track your daily fitness progress.</p>
                        <a href="member/login.php" class="portal-link">
                            Member Login <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Trainer Login -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card">
                        <div class="portal-icon-wrapper">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3 class="portal-title">Trainer</h3>
                        <p class="portal-desc">Manage your assigned clients, create custom workout routines, and provide specialized diet guidance.</p>
                        <a href="trainer/login.php" class="portal-link">
                            Trainer Login <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>

                <!-- Admin Login -->
                <div class="col-lg-4 col-md-6">
                    <div class="portal-card">
                        <div class="portal-icon-wrapper">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="portal-title">Admin</h3>
                        <p class="portal-desc">Full system administration. Manage memberships, staff, payments, and oversee all gym operations.</p>
                        <a href="admin/login.php" class="portal-link">
                            Admin Login <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="about" class="footer text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <a href="#" class="footer-brand brand-text text-decoration-none text-white">
                        <i class="fas fa-dumbbell text-primary" style="color: var(--primary) !important;"></i> Power<span>Flex</span>
                    </a>
                    <p class="text-secondary mt-3 fs-5">Building stronger bodies, focused minds, and a healthy community through dedication and expert guidance.</p>
                    
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                    
                    <div class="copyright">
                        &copy; <?php echo date('Y'); ?> PowerFlex Gym Management System. All Rights Reserved.
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Navbar Scroll Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.getElementById('mainNav');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.style.padding = '0.8rem 0';
                    navbar.style.backgroundColor = 'rgba(11, 15, 25, 0.98)';
                    navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.5)';
                } else {
                    navbar.style.padding = '1.2rem 0';
                    navbar.style.backgroundColor = 'rgba(11, 15, 25, 0.95)';
                    navbar.style.boxShadow = 'none';
                }
            });
        });
    </script>
</body>
</html>
