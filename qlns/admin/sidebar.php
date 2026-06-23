<style>
.sidebar {
    width: 250px;
    background: #2c3e50;
    color: white;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}
.sidebar-header {
    padding: 20px;
    text-align: center;
    border-bottom: 1px solid #34495e;
}
.sidebar-menu {
    list-style: none;
    padding: 0;
}
.sidebar-menu li a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}
.sidebar-menu li a:hover, .sidebar-menu li a.active {
    background: #34495e;
}
.sidebar-menu li a i {
    margin-right: 10px;
    width: 20px;
}
</style>
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-user-shield"></i> Admin Panel</h3>
        <small>Xin chào, <?php echo htmlspecialchars($_SESSION['user_fullname']); ?></small>
    </div>
    <ul class="sidebar-menu">
        <li><a href="../index.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
        <li><a href="../../employees/"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
        <li><a href="index.php" class="active"><i class="fas fa-building"></i> Quản lý phòng ban</a></li>
        <li><a href="../attendance/"><i class="fas fa-calendar-check"></i> Quản lý chấm công</a></li>
        <li><a href="../reports/"><i class="fas fa-chart-line"></i> Báo cáo thống kê</a></li>
        <?php if(isAdmin()): ?>
        <li><a href="../users/"><i class="fas fa-user-cog"></i> Quản lý người dùng</a></li>
        <?php endif; ?>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
    </ul>
</div>