<?php require_once('includes/header.php')?>
<body>

<?php
// Lấy dữ liệu thống kê
$stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
$totalEmployees = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM departments");
$totalDepartments = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(salary) as total FROM employees WHERE status = 'active'");
$totalSalary = $stmt->fetch()['total'];

// Lấy nhân viên mới nhất
$stmt = $pdo->query("SELECT e.*, d.name as department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.created_at DESC LIMIT 5");
$recentEmployees = $stmt->fetchAll();
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-users-cog"></i>
            HR Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-home"></i> Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="employees/">
                        <i class="fas fa-users"></i> Quản lý nhân viên
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="employees/add.php">
                        <i class="fas fa-user-plus"></i> Thêm nhân viên
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="admin/login.php">
                        <i class="fas fa-lock"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container">
        <!-- Welcome Section -->
        <div class="row mb-4" data-aos="fade-up">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-2">
                            <i class="fas fa-chart-line text-primary"></i> Tổng quan hệ thống
                        </h2>
                        <p class="text-muted">Chào mừng bạn đến với hệ thống quản lý nhân sự</p>
                    </div>
                    <div>
                        <span class="badge bg-primary p-3">
                            <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $totalEmployees; ?></div>
                    <div class="stat-label">Tổng số nhân viên</div>
                    <div class="stat-trend">
                        <i class="fas fa-chart-line"></i> +12% so với tháng trước
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c); color: white;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-number"><?php echo $totalDepartments; ?></div>
                    <div class="stat-label">Phòng ban</div>
                    <div class="stat-trend">
                        <i class="fas fa-plus-circle"></i> Hoạt động tốt
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe); color: white;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($totalSalary, 0, ',', '.'); ?>đ</div>
                    <div class="stat-label">Tổng lương tháng</div>
                    <div class="stat-trend">
                        <i class="fas fa-chart-line"></i> +5% so với tháng trước
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Employees Table -->
        <div class="table-container" data-aos="fade-up" data-aos-delay="400">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">
                    <i class="fas fa-user-clock text-primary"></i> Nhân viên mới nhất
                </h4>
                <a href="employees/" class="btn btn-sm btn-outline-primary">
                    Xem tất cả <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="fas fa-id-card"></i> Mã NV</th>
                            <th><i class="fas fa-user"></i> Họ tên</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> Điện thoại</th>
                            <th><i class="fas fa-briefcase"></i> Chức vụ</th>
                            <th><i class="fas fa-calendar-alt"></i> Ngày vào làm</th>
                            <th><i class="fas fa-chart-simple"></i> Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recentEmployees as $employee): ?>
                        <tr>
                            <td>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($employee['employee_code']); ?></span>
                            </td>
                            <td class="fw-bold"><?php echo htmlspecialchars($employee['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($employee['email']); ?></td>
                            <td><?php echo htmlspecialchars($employee['phone']); ?></td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($employee['hire_date'])); ?></td>
                            <td>
                                <?php
                                $statusClass = '';
                                $statusText = '';
                                switch($employee['status']) {
                                    case 'active':
                                        $statusClass = 'badge-active';
                                        $statusText = 'Đang làm';
                                        break;
                                    case 'inactive':
                                        $statusClass = 'badge-inactive';
                                        $statusText = 'Nghỉ việc';
                                        break;
                                    case 'on_leave':
                                        $statusClass = 'badge-onleave';
                                        $statusText = 'Tạm nghỉ';
                                        break;
                                }
                                ?>
                                <span class="badge-status <?php echo $statusClass; ?>">
                                    <i class="fas <?php echo $employee['status'] == 'active' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mt-4" data-aos="fade-up" data-aos-delay="500">
            <div class="col-md-12">
                <div class="d-flex gap-3 justify-content-center">
                    <a href="employees/add.php" class="btn btn-primary btn-custom">
                        <i class="fas fa-user-plus"></i> Thêm nhân viên mới
                    </a>
                    <a href="admin/attendance/" class="btn btn-success btn-custom">
                        <i class="fas fa-fingerprint"></i> Chấm công
                    </a>
                    <a href="admin/reports/" class="btn btn-info btn-custom text-white">
                        <i class="fas fa-chart-bar"></i> Báo cáo
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('includes/footer.php')?>