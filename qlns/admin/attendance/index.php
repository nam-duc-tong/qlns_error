<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

// Khởi tạo biến user_role để tránh lỗi
$user_role = $_SESSION['user_role'] ?? 'user';

// Lấy tham số lọc
$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');
$employee_id = $_GET['employee_id'] ?? '';
$status = $_GET['status'] ?? '';

// Lấy danh sách nhân viên cho dropdown
$stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees ORDER BY fullname");
$employees = $stmt->fetchAll();

// Xây dựng câu query
$sql = "SELECT a.*, e.employee_code, e.fullname, e.position, d.name as department_name 
        FROM attendance a 
        INNER JOIN employees e ON a.employee_id = e.id 
        LEFT JOIN departments d ON e.department_id = d.id 
        WHERE MONTH(a.date) = ? AND YEAR(a.date) = ?";
$params = [$month, $year];

if ($employee_id) {
    $sql .= " AND a.employee_id = ?";
    $params[] = $employee_id;
}

if ($status) {
    $sql .= " AND a.status = ?";
    $params[] = $status;
}

$sql .= " ORDER BY a.date DESC, e.fullname ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$attendances = $stmt->fetchAll();

// Thống kê
$total_present = 0;
$total_absent = 0;
$total_late = 0;
$total_half_day = 0;

foreach ($attendances as $att) {
    switch($att['status']) {
        case 'present': $total_present++; break;
        case 'absent': $total_absent++; break;
        case 'late': $total_late++; break;
        case 'half_day': $total_half_day++; break;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý chấm công - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f5f5f5; }
        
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
        
        .sidebar-header i { font-size: 48px; margin-bottom: 10px; }
        .sidebar-header h3 { font-size: 1.5rem; font-weight: 700; margin: 10px 0 5px; }
        .sidebar-header small { font-size: 0.75rem; opacity: 0.8; }
        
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
        
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-menu li a.active {
            border-left: 3px solid #667eea;
            background: rgba(102,126,234,0.2);
        }
        
        .sidebar-menu li a i { width: 24px; font-size: 18px; }
        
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
        
        .filter-card, .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-present { background: #d4edda; color: #155724; }
        .badge-absent { background: #f8d7da; color: #721c24; }
        .badge-late { background: #fff3cd; color: #856404; }
        .badge-half_day { background: #d1ecf1; color: #0c5460; }
        
        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 8px;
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
            <i class="fas fa-chart-line"></i>
            <h3>HR System</h3>
            <small>Version 2.0</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="../../employees/"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
            <li><a href="../departments/"><i class="fas fa-building"></i> Quản lý phòng ban</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-calendar-check"></i> Quản lý chấm công</a></li>
            <li><a href="../reports/"><i class="fas fa-chart-line"></i> Báo cáo thống kê</a></li>
            <?php if($user_role == 'admin'): ?>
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
                        <i class="fas fa-calendar-check text-primary"></i> Quản lý chấm công
                    </h4>
                    <small class="text-muted">Theo dõi và quản lý điểm danh nhân viên</small>
                </div>
                <div>
                    <a href="checkin.php" class="btn btn-success">
                        <i class="fas fa-fingerprint"></i> Check-in/Out
                    </a>
                    <a href="add.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm chấm công
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Có mặt</h6>
                            <h3 class="fw-bold text-success"><?php echo $total_present; ?></h3>
                        </div>
                        <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Vắng mặt</h6>
                            <h3 class="fw-bold text-danger"><?php echo $total_absent; ?></h3>
                        </div>
                        <div class="text-danger"><i class="fas fa-times-circle fa-2x"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Đi trễ</h6>
                            <h3 class="fw-bold text-warning"><?php echo $total_late; ?></h3>
                        </div>
                        <div class="text-warning"><i class="fas fa-clock fa-2x"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Nửa ngày</h6>
                            <h3 class="fw-bold text-info"><?php echo $total_half_day; ?></h3>
                        </div>
                        <div class="text-info"><i class="fas fa-sun fa-2x"></i></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter -->
        <div class="filter-card">
            <form method="GET" action="" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Tháng</label>
                    <select name="month" class="form-select">
                        <?php for($i=1; $i<=12; $i++): ?>
                        <option value="<?php echo str_pad($i, 2, '0', STR_PAD_LEFT); ?>" <?php echo $month == str_pad($i, 2, '0', STR_PAD_LEFT) ? 'selected' : ''; ?>>
                            Tháng <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Năm</label>
                    <select name="year" class="form-select">
                        <?php for($i=2020; $i<=2025; $i++): ?>
                        <option value="<?php echo $i; ?>" <?php echo $year == $i ? 'selected' : ''; ?>>
                            Năm <?php echo $i; ?>
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nhân viên</label>
                    <select name="employee_id" class="form-select">
                        <option value="">Tất cả</option>
                        <?php foreach($employees as $emp): ?>
                        <option value="<?php echo $emp['id']; ?>" <?php echo $employee_id == $emp['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($emp['employee_code'] . ' - ' . $emp['fullname']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="present" <?php echo $status == 'present' ? 'selected' : ''; ?>>Có mặt</option>
                        <option value="absent" <?php echo $status == 'absent' ? 'selected' : ''; ?>>Vắng mặt</option>
                        <option value="late" <?php echo $status == 'late' ? 'selected' : ''; ?>>Đi trễ</option>
                        <option value="half_day" <?php echo $status == 'half_day' ? 'selected' : ''; ?>>Nửa ngày</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Lọc
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Attendance Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover" id="attendanceTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-id-card"></i> Mã NV</th>
                            <th><i class="fas fa-user"></i> Họ tên</th>
                            <th><i class="fas fa-building"></i> Phòng ban</th>
                            <th><i class="fas fa-calendar-alt"></i> Ngày</th>
                            <th><i class="fas fa-clock"></i> Check-in</th>
                            <th><i class="fas fa-clock"></i> Check-out</th>
                            <th><i class="fas fa-chart-simple"></i> Trạng thái</th>
                            <th><i class="fas fa-cogs"></i> Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($attendances) > 0): ?>
                            <?php foreach($attendances as $att): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($att['employee_code']); ?></td>
                                <td><?php echo htmlspecialchars($att['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($att['department_name']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($att['date'])); ?></td>
                                <td><?php echo $att['check_in'] ? date('H:i:s', strtotime($att['check_in'])) : '--:--'; ?></td>
                                <td><?php echo $att['check_out'] ? date('H:i:s', strtotime($att['check_out'])) : '--:--'; ?></td>
                                <td>
                                    <?php
                                    $statusClass = '';
                                    $statusText = '';
                                    $statusIcon = '';
                                    switch($att['status']) {
                                        case 'present': 
                                            $statusClass = 'badge-present'; 
                                            $statusText = 'Có mặt'; 
                                            $statusIcon = 'fa-check-circle';
                                            break;
                                        case 'absent': 
                                            $statusClass = 'badge-absent'; 
                                            $statusText = 'Vắng mặt'; 
                                            $statusIcon = 'fa-times-circle';
                                            break;
                                        case 'late': 
                                            $statusClass = 'badge-late'; 
                                            $statusText = 'Đi trễ'; 
                                            $statusIcon = 'fa-clock';
                                            break;
                                        case 'half_day': 
                                            $statusClass = 'badge-half_day'; 
                                            $statusText = 'Nửa ngày'; 
                                            $statusIcon = 'fa-sun';
                                            break;
                                    }
                                    ?>
                                    <span class="badge-status <?php echo $statusClass; ?>">
                                        <i class="fas <?php echo $statusIcon; ?>"></i>
                                        <?php echo $statusText; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit.php?id=<?php echo $att['id']; ?>" class="btn btn-sm btn-warning btn-action" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $att['id']; ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Bạn có chắc muốn xóa?')" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted d-block mb-3"></i>
                                    <h5 class="text-muted">Không có dữ liệu chấm công</h5>
                                    <p class="text-muted">Chưa có dữ liệu chấm công trong tháng này.</p>
                                    <a href="checkin.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-fingerprint"></i> Check-in ngay
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tự động đóng alert
        setTimeout(function() {
            document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>