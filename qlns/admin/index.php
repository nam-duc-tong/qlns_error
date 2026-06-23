<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/session.php';
requireLogin();

// Lấy thông tin người dùng hiện tại
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$user_role = $_SESSION['user_role'];
$user_fullname = $_SESSION['user_fullname'];

// Thống kê
$stats = [];

// Tổng nhân viên
$stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
$stats['total_employees'] = $stmt->fetch()['total'];

// Nhân viên đang làm
$stmt = $pdo->query("SELECT COUNT(*) as total FROM employees WHERE status = 'active'");
$stats['active_employees'] = $stmt->fetch()['total'];

// Tổng phòng ban
$stmt = $pdo->query("SELECT COUNT(*) as total FROM departments");
$stats['total_departments'] = $stmt->fetch()['total'];

// Tổng lương
$stmt = $pdo->query("SELECT SUM(salary) as total FROM employees WHERE status = 'active'");
$stats['total_salary'] = $stmt->fetch()['total'];

// Nhân viên mới trong tháng
$firstDayOfMonth = date('Y-m-01');
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM employees WHERE created_at >= ?");
$stmt->execute([$firstDayOfMonth]);
$stats['new_this_month'] = $stmt->fetch()['total'];

// Lấy danh sách nhân viên mới
$stmt = $pdo->query("SELECT e.*, d.name as dept_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.created_at DESC LIMIT 10");
$recent_employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Quản lý nhân sự</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        body {
            background: #f5f5f5;
            overflow-x: hidden;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            transition: all 0.3s;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h3 {
            font-weight: 700;
            margin: 10px 0 5px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .sidebar-menu li a {
            display: block;
            padding: 12px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 35px;
        }
        
        .sidebar-menu li a i {
            margin-right: 12px;
            width: 20px;
        }
        
        .main-content {
            margin-left: 280px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-users-cog fa-3x"></i>
            <h3>HR System</h3>
            <small>Version 2.0</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="../employees/"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
            <li><a href="departments/"><i class="fas fa-building"></i> Quản lý phòng ban</a></li>
            <li><a href="attendance/"><i class="fas fa-calendar-check"></i> Quản lý chấm công</a></li>
            <li><a href="reports/"><i class="fas fa-chart-line"></i> Báo cáo thống kê</a></li>
            <?php if($user_role == 'admin'): ?>
            <li><a href="users/"><i class="fas fa-user-cog"></i> Quản lý người dùng</a></li>
            <?php endif; ?>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold">Xin chào, <?php echo htmlspecialchars($user_fullname); ?>!</h4>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y H:i:s'); ?> | 
                        Vai trò: <span class="badge bg-primary"><?php echo $user_role; ?></span>
                    </small>
                </div>
                <div>
                    <a href="logout.php" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-3">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="mb-0 fw-bold"><?php echo $stats['total_employees']; ?></h3>
                            <small class="text-muted">Tổng nhân viên</small>
                        </div>
                        <div class="text-success">
                            <i class="fas fa-chart-line"></i> +12%
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon bg-success bg-opacity-10 text-success mb-3">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <h3 class="mb-0 fw-bold"><?php echo $stats['active_employees']; ?></h3>
                            <small class="text-muted">Đang làm việc</small>
                        </div>
                        <div class="text-info">
                            <i class="fas fa-percent"></i> <?php echo round(($stats['active_employees']/$stats['total_employees'])*100); ?>%
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon bg-info bg-opacity-10 text-info mb-3">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3 class="mb-0 fw-bold"><?php echo $stats['total_departments']; ?></h3>
                            <small class="text-muted">Phòng ban</small>
                        </div>
                        <div>
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning mb-3">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3 class="mb-0 fw-bold"><?php echo $stats['new_this_month']; ?></h3>
                            <small class="text-muted">Nhân viên mới (tháng này)</small>
                        </div>
                        <div>
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Employees -->
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fas fa-user-clock"></i> Nhân viên mới nhất
                </h5>
                <a href="../employees/" class="btn btn-sm btn-primary">Xem tất cả <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Phòng ban</th>
                            <th>Chức vụ</th>
                            <th>Lương</th>
                            <th>Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_employees as $emp): ?>
                        <tr>
                            <td><code><?php echo $emp['employee_code']; ?></code></td>
                            <td class="fw-bold"><?php echo htmlspecialchars($emp['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($emp['email']); ?></td>
                            <td><?php echo htmlspecialchars($emp['dept_name']); ?></td>
                            <td><?php echo htmlspecialchars($emp['position']); ?></td>
                            <td><?php echo number_format($emp['salary'], 0, ',', '.'); ?>đ</td>
                            <td><?php echo date('d/m/Y', strtotime($emp['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>