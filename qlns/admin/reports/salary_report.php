<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

$department_id = $_GET['department_id'] ?? '';

// Lấy danh sách phòng ban
$stmt = $pdo->query("SELECT * FROM departments");
$departments = $stmt->fetchAll();

// Query thống kê lương theo phòng ban
$sql = "SELECT 
    d.id,
    d.name as department_name,
    COUNT(e.id) as employee_count,
    SUM(e.salary) as total_salary,
    AVG(e.salary) as avg_salary,
    MAX(e.salary) as max_salary,
    MIN(e.salary) as min_salary
    FROM departments d
    LEFT JOIN employees e ON d.id = e.department_id AND e.status = 'active'
    GROUP BY d.id
    ORDER BY total_salary DESC";

$stmt = $pdo->query($sql);
$salary_by_dept = $stmt->fetchAll();

// Top lương cao nhất
$stmt = $pdo->query("
    SELECT employee_code, fullname, position, salary, d.name as department_name
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    WHERE e.status = 'active'
    ORDER BY e.salary DESC
    LIMIT 10
");
$top_salaries = $stmt->fetchAll();

// Thống kê tổng thể
$stmt = $pdo->query("
    SELECT 
        SUM(salary) as total,
        AVG(salary) as average,
        MAX(salary) as max,
        MIN(salary) as min,
        COUNT(*) as total_employees
    FROM employees 
    WHERE status = 'active'
");
$overall = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo lương - HR System</title>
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
        
        .salary-highlight {
            font-size: 28px;
            font-weight: 800;
            color: #28a745;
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
                        <i class="fas fa-money-bill-wave text-success"></i> Báo cáo lương
                    </h4>
                    <small class="text-muted">Thống kê lương theo phòng ban và cá nhân</small>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> In báo cáo
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Overall Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h6 class="text-muted">Tổng lương tháng</h6>
                    <h3 class="fw-bold text-success"><?php echo number_format($overall['total'], 0, ',', '.'); ?>đ</h3>
                    <small><?php echo $overall['total_employees']; ?> nhân viên</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h6 class="text-muted">Lương trung bình</h6>
                    <h3 class="fw-bold text-primary"><?php echo number_format($overall['average'], 0, ',', '.'); ?>đ</h3>
                    <small>Bình quân mỗi nhân viên</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h6 class="text-muted">Lương cao nhất</h6>
                    <h3 class="fw-bold text-warning"><?php echo number_format($overall['max'], 0, ',', '.'); ?>đ</h3>
                    <small>Cao nhất trong công ty</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <h6 class="text-muted">Lương thấp nhất</h6>
                    <h3 class="fw-bold text-info"><?php echo number_format($overall['min'], 0, ',', '.'); ?>đ</h3>
                    <small>Thấp nhất trong công ty</small>
                </div>
            </div>
        </div>
        
        <!-- Salary by Department -->
        <div class="row">
            <div class="col-md-7 mb-3">
                <div class="table-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-building"></i> Lương theo phòng ban</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-success">
                                <tr>
                                    <th>Phòng ban</th>
                                    <th class="text-center">Số NV</th>
                                    <th class="text-end">Tổng lương</th>
                                    <th class="text-end">TB lương</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($salary_by_dept as $dept): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($dept['department_name']); ?></strong></td>
                                    <td class="text-center"><?php echo $dept['employee_count']; ?></td>
                                    <td class="text-end"><?php echo number_format($dept['total_salary'], 0, ',', '.'); ?>đ</td>
                                    <td class="text-end"><?php echo number_format($dept['avg_salary'], 0, ',', '.'); ?>đ</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-5 mb-3">
                <div class="chart-card">
                    <h5 class="fw-bold mb-3"><i class="fas fa-chart-pie"></i> Tỷ lệ lương theo phòng ban</h5>
                    <canvas id="salaryChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Top Salaries -->
        <div class="table-card">
            <h5 class="fw-bold mb-3"><i class="fas fa-trophy"></i> Top 10 nhân viên có lương cao nhất</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Phòng ban</th>
                            <th>Chức vụ</th>
                            <th class="text-end">Lương</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($top_salaries as $emp): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($emp['employee_code']); ?></td>
                            <td><strong><?php echo htmlspecialchars($emp['fullname']); ?></strong></td>
                            <td><?php echo htmlspecialchars($emp['department_name']); ?></td>
                            <td><?php echo htmlspecialchars($emp['position']); ?></td>
                            <td class="text-end text-success fw-bold"><?php echo number_format($emp['salary'], 0, ',', '.'); ?>đ</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Salary Chart
        const ctx = document.getElementById('salaryChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [<?php 
                    $labels = [];
                    $data = [];
                    foreach($salary_by_dept as $dept) {
                        if($dept['total_salary'] > 0) {
                            $labels[] = "'" . addslashes($dept['department_name']) . "'";
                            $data[] = $dept['total_salary'];
                        }
                    }
                    echo implode(',', $labels);
                ?>],
                datasets: [{
                    data: [<?php echo implode(',', $data); ?>],
                    backgroundColor: ['#667eea', '#f093fb', '#4facfe', '#43e97b', '#fa709a', '#fee140', '#30cfd0', '#a8edea'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>