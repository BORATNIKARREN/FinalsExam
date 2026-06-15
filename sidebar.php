<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <img src="css/asset/jjjjjj.PNG"
                 onerror="this.src='https://via.placeholder.com/50/1a4731/ffffff?text=E'"
                 alt="ESTI" width="50" height="50">
        </div>
        <div class="sidebar-brand-text">
            <strong>ESTI</strong>
            <small>College Grading<br>Management System</small>
        </div>
    </div>
    <div class="sidebar-portal">ADMIN PORTAL</div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $current_page === 'dashboard' ? 'active' : '' ?>">
            <i class="fa fa-home"></i> Dashboard
        </a>
        <a href="students.php" class="<?= $current_page === 'students' ? 'active' : '' ?>">
            <i class="fa fa-user-graduate"></i> Student
        </a>
        <a href="subjects.php" class="<?= $current_page === 'subjects' ? 'active' : '' ?>">
            <i class="fa fa-book"></i> Subject
        </a>
        <a href="classes.php" class="<?= $current_page === 'classes' ? 'active' : '' ?>">
            <i class="fa fa-users"></i> Class and Section
        </a>
        <a href="departments.php" class="<?= $current_page === 'departments' ? 'active' : '' ?>">
            <i class="fa fa-building"></i> Department
        </a>
        <a href="faculty.php" class="<?= $current_page === 'faculty' ? 'active' : '' ?>">
            <i class="fa fa-chalkboard-teacher"></i> Faculty
        </a>
    </nav>
    <div class="sidebar-logout">
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>
</div>

<!-- MAIN CONTENT WRAPPER -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-title"><?= $page_title ?? 'Dashboard' ?></div>
        <div class="topbar-dropdown" id="userDropdown">
            <div class="topbar-user" onclick="toggleDropdown()">
                <div class="topbar-user-info">
                    <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong>
                    <span><?= htmlspecialchars($_SESSION['admin_role'] ?? 'Administrator') ?></span>
                </div>
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
                <i class="fa fa-chevron-down ms-1" style="font-size:11px;color:#aaa;"></i>
            </div>
            <div class="topbar-dropdown-menu" id="dropdownMenu">
                <a href="#"><i class="fa fa-user"></i> Profile</a>
                <a href="#"><i class="fa fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

<script>
function toggleDropdown() {
    document.getElementById('dropdownMenu').classList.toggle('show');
}
document.addEventListener('click', function(e) {
    var d = document.getElementById('userDropdown');
    if (d && !d.contains(e.target)) {
        document.getElementById('dropdownMenu').classList.remove('show');
    }
});
</script>