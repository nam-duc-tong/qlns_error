<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$department_id = $_GET['department_id'] ?? '';

// Lấy danh sách phòng ban
$stmt = $pdo->query("SELECT * FROM departments");
$departments = $stmt->fetchAll();

// Query báo cáo chấm công chi tiết
$sql = "
    SELECT 
        e.id,
        e.employee_code,
        e.fullname,
        d.name as department_name,
        e.position,
        COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_days,
        COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent_days,
        COUNT(CASE WHEN a.status = 'late' THEN 1 END) as late_days,
        COUNT(CASE WHEN a.status = 'half_day' THEN 1 END) as half_days,
        COUNT(a.id) as total_attendance,
        ROUND(AVG(CASE WHEN a.check_in IS NOT NULL THEN 1 ELSE 0 END) * 100, 2) as attendance_rate
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    LEFT JOIN attendance a ON e.id = a.employee_id AND MONTH(a.date) = ? AND YEAR(a.date) = ?
    WHERE e.status = 'active'
";

$params = [$month, $year];

if ($department_id) {
    $sql .= " AND e.department_id = ?";
    $params[] = $department_id;
}

$sql .= " GROUP BY e.id ORDER BY attendance_rate DESC, e.fullname";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$report = $stmt->fetchAll();

// Tính tổng số ngày trong tháng
$total_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo cáo chấm công - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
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
        
        .filter-card, .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .progress {
            height: 8px;
            border-radius: 10px;
        }
        
        .attendance-rate {
            font-weight: 700;
            font-size: 14px;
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
                        <i class="fas fa-calendar-check text-warning"></i> Báo cáo chấm công
                    </h4>
                    <small class="text-muted">Thống kê ngày công theo tháng</small>
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-success">
                        <i class="fas fa-print"></i> In báo cáo
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Filter -->
        <div class="filter-card">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tháng</label>
                    <select name="month" class="form-select">
                        <?php for($i=1; $i<=12; $i++): ?>
                        <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>" <?php echo $month == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : ''; ?>>
                            Tháng <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Năm</label>
                    <select name="year" class="form-select">
                        <?php for($i=2020; $i<=2025; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $year == $i ? 'selected' : ''; ?>>
                            Năm <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phòng ban</label>
                    <select name="department_id" class="form-select">
                        <option value="">Tất cả</option>
                        <?php foreach($departments as $dept): ?>
                        <option value="<?php echo $dept['id']; ?>" <?php echo $department_id == $dept['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($dept['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-chart-bar"></i> Xem báo cáo
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Report Table -->
        <div class="table-card">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-file-alt"></i> Báo cáo tháng <?php echo $month . '/' . $year; ?>
                <small class="text-muted">(Tổng số ngày làm việc: <?php echo $total_days; ?> ngày)</small>
            </h5>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Phòng ban</th>
                            <th class="text-center">Có mặt</th>
                            <th class="text-center">Vắng mặt</th>
                            <th class="text-center">Đi trễ</th>
                            <th class="text-center">Nửa ngày</th>
                            <th class="text-center">Tỷ lệ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($report as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['employee_code']); ?></td>
                            <td><strong><?php echo htmlspecialchars($row['fullname']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                            <td class="text-center text-success fw-bold"><?php echo $row['present_days']; ?></td>
                            <td class="text-center text-danger"><?php echo $row['absent_days']; ?></td>
                            <td class="text-center text-warning"><?php echo $row['late_days']; ?></td>
                            <td class="text-center text-info"><?php echo $row['half_days']; ?></td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2">
                                        <div class="progress-bar bg-success" style="width: <?php echo $row['attendance_rate']; ?>%"></div>
                                    </div>
                                    <span class="attendance-rate"><?php echo $row['attendance_rate']; ?>%</span>
                                </div>
                            </td>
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