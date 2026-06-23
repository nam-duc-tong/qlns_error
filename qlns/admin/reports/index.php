<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

// Lấy thống kê tổng quan
$stats = [];

// Tổng số nhân viên
$stmt = $pdo->query("SELECT COUNT(*) as total FROM employees");
$stats['total_employees'] = $stmt->fetch()['total'];

// Nhân viên theo trạng thái
$stmt = $pdo->query("SELECT 
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active,
    SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) as inactive,
    SUM(CASE WHEN status = 'on_leave' THEN 1 ELSE 0 END) as on_leave
    FROM employees");
$status_stats = $stmt->fetch();

// Tổng lương
$stmt = $pdo->query("SELECT SUM(salary) as total, AVG(salary) as average FROM employees WHERE status = 'active'");
$salary_stats = $stmt->fetch();

// Thống kê chấm công tháng này
$current_month = date('m');
$current_year = date('Y');
$stmt = $pdo->prepare("
    SELECT 
        COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
        COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
        COUNT(CASE WHEN status = 'late' THEN 1 END) as late,
        COUNT(CASE WHEN status = 'half_day' THEN 1 END) as half_day,
        COUNT(*) as total
    FROM attendance 
    WHERE MONTH(date) = ? AND YEAR(date) = ?
");
$stmt->execute([$current_month, $current_year]);
$attendance_stats = $stmt->fetch();

if (!$attendance_stats['total']) {
    $attendance_stats = ['present' => 0, 'absent' => 0, 'late' => 0, 'half_day' => 0, 'total' => 0];
}

// Top phòng ban
$stmt = $pdo->query("
    SELECT d.name, COUNT(e.id) as employee_count 
    FROM departments d 
    LEFT JOIN employees e ON d.id = e.department_id 
    GROUP BY d.id 
    ORDER BY employee_count DESC 
");
$top_departments = $stmt->fetchAll();

// Thống kê nhân viên theo phòng ban chi tiết
$stmt = $pdo->query("
    SELECT 
        d.name as department_name,
        COUNT(e.id) as employee_count,
        SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) as active_count,
        SUM(e.salary) as total_salary
    FROM departments d
    LEFT JOIN employees e ON d.id = e.department_id
    GROUP BY d.id
    ORDER BY employee_count DESC
");
$dept_stats = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo thống kê - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .sidebar-header i {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        .sidebar-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 10px 0 5px;
        }
        
        .sidebar-header small {
            font-size: 0.75rem;
            opacity: 0.8;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            gap: 12px;
        }
        
        .sidebar-menu li a i {
            width: 24px;
            font-size: 18px;
        }
        
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-menu li a.active {
            border-left: 3px solid #667eea;
            background: rgba(102,126,234,0.2);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 20px;
            min-height: 100vh;
        }
        
        /* Top Bar */
        .top-bar {
            background: white;
            padding: 20px 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h4 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 15px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .chart-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .chart-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .chart-title i {
            color: #667eea;
            font-size: 22px;
        }
        
        /* Department Cards */
        .dept-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            cursor: pointer;
        }
        
        .dept-card:hover {
            transform: translateX(8px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-left: 4px solid #667eea;
        }
        
        .dept-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .dept-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dept-count {
            font-size: 24px;
            font-weight: 800;
            color: #667eea;
        }
        
        .dept-label {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .progress {
            height: 6px;
            border-radius: 10px;
            margin-top: 10px;
        }
        
        /* Report Links */
        .report-link-card {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
            height: 100%;
        }
        
        .report-link-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .report-link-card i {
            font-size: 48px;
            color: white;
            margin-bottom: 15px;
        }
        
        .report-link-card h6 {
            color: white;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .report-link-card small {
            color: rgba(255,255,255,0.8);
        }
        
        .quick-link {
            text-decoration: none;
            display: block;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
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
            <i class="fas fa-chart-line"></i>
            <h3>HR System</h3>
            <small>Version 2.0</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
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
        <div class="top-bar fade-in-up">
            <div>
                <h4><i class="fas fa-chart-pie"></i> Báo cáo & Thống kê</h4>
                <p class="text-muted mb-0">Tổng quan dữ liệu nhân sự chi tiết</p>
            </div>
            <div>
                <span class="badge bg-primary p-2">
                    <i class="fas fa-calendar-alt"></i> <?php echo date('d/m/Y'); ?>
                </span>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #667eea20, #764ba220); color: #667eea;">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number"><?php echo $stats['total_employees']; ?></div>
                    <div class="stat-label">Tổng số nhân viên</div>
                    <div class="mt-2">
                        <small class="text-success"><i class="fas fa-arrow-up"></i> +12% so với tháng trước</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #28a74520; color: #28a745;">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-number text-success"><?php echo $status_stats['active']; ?></div>
                    <div class="stat-label">Đang làm việc</div>
                    <div class="mt-2">
                        <small class="text-muted">Chiếm <?php echo $stats['total_employees'] > 0 ? round(($status_stats['active']/$stats['total_employees'])*100) : 0; ?>% tổng số</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ffc10720; color: #ffc107;">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-number"><?php echo number_format($salary_stats['total'], 0, ',', '.'); ?>đ</div>
                    <div class="stat-label">Tổng quỹ lương</div>
                    <div class="mt-2">
                        <small class="text-muted">Bình quân: <?php echo number_format($salary_stats['average'], 0, ',', '.'); ?>đ/NV</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #17a2b820; color: #17a2b8;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="stat-number"><?php echo count($top_departments); ?></div>
                    <div class="stat-label">Phòng ban</div>
                    <div class="mt-2">
                        <small class="text-muted">Đang hoạt động</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts Row -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="100">
                <div class="chart-card">
                    <div class="chart-title">
                        <i class="fas fa-chart-pie"></i>
                        <span>Nhân viên theo trạng thái</span>
                    </div>
                    <canvas id="statusChart" height="280"></canvas>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <small class="text-success">Đang làm</small>
                                <div class="fw-bold"><?php echo $status_stats['active']; ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-danger">Nghỉ việc</small>
                                <div class="fw-bold"><?php echo $status_stats['inactive']; ?></div>
                            </div>
                            <div class="col-4">
                                <small class="text-warning">Tạm nghỉ</small>
                                <div class="fw-bold"><?php echo $status_stats['on_leave']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3" data-aos="fade-up" data-aos-delay="200">
                <div class="chart-card">
                    <div class="chart-title">
                        <i class="fas fa-chart-bar"></i>
                        <span>Chấm công tháng <?php echo $current_month . '/' . $current_year; ?></span>
                    </div>
                    <canvas id="attendanceChart" height="280"></canvas>
                    <div class="mt-3">
                        <div class="row text-center">
                            <div class="col-3">
                                <small class="text-success">Có mặt</small>
                                <div class="fw-bold"><?php echo $attendance_stats['present']; ?></div>
                            </div>
                            <div class="col-3">
                                <small class="text-danger">Vắng mặt</small>
                                <div class="fw-bold"><?php echo $attendance_stats['absent']; ?></div>
                            </div>
                            <div class="col-3">
                                <small class="text-warning">Đi trễ</small>
                                <div class="fw-bold"><?php echo $attendance_stats['late']; ?></div>
                            </div>
                            <div class="col-3">
                                <small class="text-info">Nửa ngày</small>
                                <div class="fw-bold"><?php echo $attendance_stats['half_day']; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Department Stats -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="chart-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="chart-title">
                        <i class="fas fa-building"></i>
                        <span>Thống kê nhân sự theo phòng ban</span>
                    </div>
                    <div class="row">
                        <?php foreach($dept_stats as $index => $dept): ?>
                        <div class="col-md-6 mb-3">
                            <div class="dept-card">
                                <div class="dept-name">
                                    <i class="fas fa-building me-2" style="color: #667eea;"></i>
                                    <?php echo htmlspecialchars($dept['department_name']); ?>
                                </div>
                                <div class="dept-stats">
                                    <div>
                                        <div class="dept-count"><?php echo $dept['employee_count']; ?></div>
                                        <div class="dept-label">Nhân viên</div>
                                    </div>
                                    <div>
                                        <div class="dept-count text-success"><?php echo $dept['active_count']; ?></div>
                                        <div class="dept-label">Đang làm</div>
                                    </div>
                                    <div>
                                        <div class="dept-count text-warning"><?php echo number_format($dept['total_salary'], 0, ',', '.'); ?>đ</div>
                                        <div class="dept-label">Tổng lương</div>
                                    </div>
                                </div>
                                <?php 
                                $percentage = $stats['total_employees'] > 0 ? ($dept['employee_count'] / $stats['total_employees']) * 100 : 0;
                                ?>
                                <div class="progress">
                                    <div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: linear-gradient(90deg, #667eea, #764ba2);"></div>
                                </div>
                                <small class="text-muted">Chiếm <?php echo round($percentage, 1); ?>% tổng nhân sự</small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Report Links -->
        <div class="row" data-aos="fade-up" data-aos-delay="400">
            <div class="col-md-12 mb-3">
                <div class="chart-title mb-3">
                    <i class="fas fa-file-alt"></i>
                    <span>Báo cáo chi tiết</span>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <a href="employee_report.php" class="quick-link">
                    <div class="report-link-card">
                        <i class="fas fa-users"></i>
                        <h6>Báo cáo nhân viên</h6>
                        <small>Danh sách & thông tin chi tiết</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="salary_report.php" class="quick-link">
                    <div class="report-link-card">
                        <i class="fas fa-money-bill-wave"></i>
                        <h6>Báo cáo lương</h6>
                        <small>Thống kê lương theo phòng ban</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="attendance_report.php" class="quick-link">
                    <div class="report-link-card">
                        <i class="fas fa-calendar-check"></i>
                        <h6>Báo cáo chấm công</h6>
                        <small>Thống kê ngày công</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="department_report.php" class="quick-link">
                    <div class="report-link-card">
                        <i class="fas fa-building"></i>
                        <h6>Báo cáo phòng ban</h6>
                        <small>Thống kê theo phòng ban</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Đang làm việc', 'Đã nghỉ việc', 'Tạm nghỉ'],
                datasets: [{
                    data: [<?php echo $status_stats['active'] . ',' . $status_stats['inactive'] . ',' . $status_stats['on_leave']; ?>],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw || 0;
                                let total = <?php echo $stats['total_employees']; ?>;
                                let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
        
        // Attendance Chart
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: ['Có mặt', 'Vắng mặt', 'Đi trễ', 'Nửa ngày'],
                datasets: [{
                    label: 'Số lượt',
                    data: [<?php echo $attendance_stats['present'] . ',' . $attendance_stats['absent'] . ',' . $attendance_stats['late'] . ',' . $attendance_stats['half_day']; ?>],
                    backgroundColor: ['#28a745', '#dc3545', '#ffc107', '#17a2b8'],
                    borderRadius: 10,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                let value = context.raw || 0;
                                return `${label}: ${value}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: '#f0f0f0'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>