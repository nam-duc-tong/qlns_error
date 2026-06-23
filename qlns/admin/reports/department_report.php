<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

// Query thống kê phòng ban
$sql = "
    SELECT 
        d.id,
        d.name as department_name,
        d.description,
        COUNT(e.id) as total_employees,
        SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) as active_employees,
        SUM(CASE WHEN e.status = 'inactive' THEN 1 ELSE 0 END) as inactive_employees,
        SUM(e.salary) as total_salary,
        AVG(e.salary) as avg_salary,
        COUNT(CASE WHEN e.position LIKE '%Trưởng%' OR e.position LIKE '%Manager%' THEN 1 END) as manager_count
    FROM departments d
    LEFT JOIN employees e ON d.id = e.department_id
    GROUP BY d.id
    ORDER BY total_employees DESC
";

$stmt = $pdo->query($sql);
$departments = $stmt->fetchAll();

// Tổng quan công ty
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_employees,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_employees,
        SUM(salary) as total_salary
    FROM employees
");
$company_stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo phòng ban - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f5f5f5; }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
        }
        
        .sidebar-header {
            padding: 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
        
        .stat-card, .table-card, .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .dept-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }
        
        .dept-card:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        @media (max-width: 768px) {
            .sidebar { left: -280px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-chart-line fa-3x"></i>
            <h3>HR System</h3>
            <small>Version 2.0</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../index.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="../../employees/"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
            <li><a href="../departments/"><i class="fas fa-building"></i> Quản lý phòng ban</a></li>
            <li><a href="../attendance/"><i class="fas fa-calendar-check"></i> Quản lý chấm công</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-chart-line"></i> Báo cáo thống kê</a></li>
            <?php if($_SESSION['user_role'] == 'admin'): ?>
            <li><a href="../users/"><i class="fas fa-user-cog"></i> Quản lý người dùng</a></li>
            <?php endif; ?>
            <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold">
                        <i class="fas fa-building text-info"></i> Báo cáo phòng ban
                    </h4>
                    <small class="text-muted">Thống kê chi tiết theo từng phòng ban</small>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> In báo cáo
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Company Overview -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Tổng nhân viên</h6>
                            <h2 class="fw-bold mb-0"><?php echo $company_stats['total_employees']; ?></h2>
                        </div>
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Đang làm việc</h6>
                            <h2 class="fw-bold mb-0 text-success"><?php echo $company_stats['active_employees']; ?></h2>
                        </div>
                        <i class="fas fa-user-check fa-2x text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Tổng quỹ lương</h6>
                            <h2 class="fw-bold mb-0 text-warning"><?php echo number_format($company_stats['total_salary'], 0, ',', '.'); ?>đ</h2>
                        </div>
                        <i class="fas fa-money-bill-wave fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Department List -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-list"></i> Danh sách phòng ban</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-info">
                                <tr>
                                    <th>Phòng ban</th>
                                    <th>Mô tả</th>
                                    <th class="text-center">Tổng NV</th>
                                    <th class="text-center">Đang làm</th>
                                    <th class="text-center">Nghỉ/Tạm nghỉ</th>
                                    <th class="text-center">Quản lý</th>
                                    <th class="text-end">Tổng lương</th>
                                    <th class="text-end">Lương TB</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($departments as $dept): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($dept['department_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($dept['description']); ?></td>
                                    <td class="text-center fw-bold"><?php echo $dept['total_employees']; ?></td>
                                    <td class="text-center text-success"><?php echo $dept['active_employees']; ?></td>
                                    <td class="text-center text-danger"><?php echo $dept['inactive_employees']; ?></td>
                                    <td class="text-center"><?php echo $dept['manager_count']; ?></td>
                                    <td class="text-end"><?php echo number_format($dept['total_salary'], 0, ',', '.'); ?>đ</td>
                                    <td class="text-end"><?php echo number_format($dept['avg_salary'], 0, ',', '.'); ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>