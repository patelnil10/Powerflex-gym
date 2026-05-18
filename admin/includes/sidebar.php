        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Power<span>Flex</span></h3>
            </div>
            <ul class="list-unstyled components">
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <a href="index.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'members.php' ? 'active' : ''; ?>">
                    <a href="members.php"><i class="fa-solid fa-users"></i> Manage Members</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'payments.php' ? 'active' : ''; ?>">
                    <a href="payments.php"><i class="fa-solid fa-credit-card"></i> Payments</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'trainers.php' ? 'active' : ''; ?>">
                    <a href="trainers.php"><i class="fa-solid fa-dumbbell"></i> Manage Trainers</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'assignments.php' ? 'active' : ''; ?>">
                    <a href="assignments.php"><i class="fa-solid fa-link"></i> Trainer Assignments</a>
                </li>
                <li>
                    <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <div class="top-navbar">
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=4e73df&color=fff" class="rounded-circle" width="35" height="35" alt="Admin">
                        <span class="ms-2 fw-semibold">Administrator</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-power-off text-danger me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
