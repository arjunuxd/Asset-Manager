<?php
// ============================================
// navbar.php - Shared Navigation Bar
// Includes responsive hamburger menu for mobile
// ============================================
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="navbar-brand">
        <span class="brand-icon">📦</span>
        Asset Manager
        <span class="brand-dot"></span>
    </div>

    <!-- Desktop links -->
    <ul class="navbar-links">
        <li>
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                📊 Dashboard
            </a>
        </li>
        <li>
            <a href="assets.php" class="<?= $currentPage === 'assets.php' ? 'active' : '' ?>">
                📦 Assets
            </a>
        </li>
        <li>
            <a href="assign.php" class="<?= $currentPage === 'assign.php' ? 'active' : '' ?>">
                🔁 Assign / Return
            </a>
        </li>
        <li>
            <a href="index.php?logout=1" class="logout-link">🚪 Logout</a>
        </li>
    </ul>

    <!-- Hamburger button (mobile only) -->
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
    </button>
</nav>

<!-- Mobile dropdown menu -->
<div class="navbar-mobile" id="mobileMenu">
    <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
        📊 Dashboard
    </a>
    <a href="assets.php" class="<?= $currentPage === 'assets.php' ? 'active' : '' ?>">
        📦 Assets
    </a>
    <a href="assign.php" class="<?= $currentPage === 'assign.php' ? 'active' : '' ?>">
        🔁 Assign / Return
    </a>
    <a href="index.php?logout=1" class="mob-logout">🚪 Logout</a>
</div>