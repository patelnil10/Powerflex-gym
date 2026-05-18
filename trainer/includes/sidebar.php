        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3>Power<span>Flex</span></h3>
            </div>
            <ul class="list-unstyled components">
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'members.php' ? 'active' : ''; ?>">
                    <a href="members.php"><i class="fa-solid fa-users"></i> My Members</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'workout_plans.php' ? 'active' : ''; ?>">
                    <a href="workout_plans.php"><i class="fa-solid fa-dumbbell"></i> Workout Plans</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'diet_plans.php' ? 'active' : ''; ?>">
                    <a href="diet_plans.php"><i class="fa-solid fa-apple-whole"></i> Diet Plans</a>
                </li>
                <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                    <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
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
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($trainerRow['name'] ?? 'Trainer'); ?>&background=4e73df&color=fff" class="rounded-circle" width="35" height="35" alt="Trainer">
                        <span class="ms-2 fw-semibold"><?php echo htmlspecialchars($trainerRow['name'] ?? 'Trainer'); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fa-solid fa-power-off text-danger me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
