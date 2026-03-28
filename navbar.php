<?php
// navbar.php - Shared Navigation Component

// Detect the current page for dynamic links
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="navbar">
    <a href="index.html" class="logo">🪙 Expense Manager</a>

    <!-- Hamburger icon for mobile view -->
    <div class="menu-icon" id="menu-icon">
        &#9776;
    </div>

    <!-- Navigation Links -->
    <nav id="nav-links">
        <a href="index.html">Home</a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($current_page == 'dashboard.php'): ?>
                <!-- Dashboard specific: Only Home and Logout as requested -->
                <a href="logout.php" class="nav-btn login-btn">Logout</a>
            <?php else: ?>
                <!-- Other logged-in pages -->
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php" class="nav-btn login-btn">Logout</a>
            <?php endif; ?>
        <?php else: ?>
            <!-- Logged-out pages -->
            <a href="login.php" class="nav-btn login-btn">Login</a>
            <a href="register.php" class="nav-btn register-btn">Register</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Link to external JS -->
<script src="script.js"></script>