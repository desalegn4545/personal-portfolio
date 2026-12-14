
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="admin-sidebar" id="adminSidebar">

    <div class="sidebar-brand">
        <h2>MyPortfolio</h2>
        <p>Admin Panel</p>
    </div>

    <nav class="sidebar-menu">

        <a href="dashboard.php"
           class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span>🏠</span> Dashboard
        </a>

        <a href="messages.php"
           class="<?= $currentPage === 'messages.php' ? 'active' : '' ?>">
            <span>✉️</span> Messages
        </a>

        <a href="projects.php"
           class="<?= $currentPage === 'projects.php' ? 'active' : '' ?>">
            <span>💼</span> Projects
        </a>

        <a href="skills.php"
           class="<?= $currentPage === 'skills.php' ? 'active' : '' ?>">
            <span>⚡</span> Skills
        </a>

        <a href="education.php"
           class="<?= $currentPage === 'education.php' ? 'active' : '' ?>">
            <span>🎓</span> Education
        </a>

        <a href="services.php"
           class="<?= $currentPage === 'services.php' ? 'active' : '' ?>">
            <span>🛠️</span> Services
        </a>

        <a href="settings.php"
           class="<?= $currentPage === 'settings.php' ? 'active' : '' ?>">
            <span>⚙️</span> Settings
        </a>

        <a href="../index.php" target="_blank">
            <span>🌐</span> View Portfolio
        </a>

        <a href="logout.php" class="logout-link">
            <span>🚪</span> Logout
        </a>

    </nav>

</aside>
