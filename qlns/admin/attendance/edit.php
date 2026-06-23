<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';
requireLogin();

$id = $_GET['id'] ?? 0;
$message = '';
$message_type = '';

// Lấy thông tin chấm công
$stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = ?");
$stmt->execute([$id]);
$attendance = $stmt->fetch();

if (!$attendance) {
    header('Location: index.php');
    exit();
}

// Lấy danh sách nhân viên
$stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees ORDER BY fullname");
$employees = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_id = $_POST['employee_id'];
    $date = $_POST['date'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];
    
    $stmt = $pdo->prepare("UPDATE attendance SET employee_id = ?, date = ?, check_in = ?, check_out = ?, status = ?, notes = ? WHERE id = ?");
    if ($stmt->execute([$employee_id, $date, $check_in, $check_out, $status, $notes, $id])) {
        $message = 'Cập nhật chấm công thành công!';
        $message_type = 'success';
        
        // Refresh data
        $stmt = $pdo->prepare("SELECT * FROM attendance WHERE id = ?");
        $stmt->execute([$id]);
        $attendance = $stmt->fetch();
    } else {
        $message = 'Cập nhật thất bại!';
        $message_type = 'danger';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa chấm công - HR System</title>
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
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: 0 auto;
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
            <i class="fas fa-users-cog fa-3x"></i>
            <h3>HR System</h3>
            <small>Version 2.0</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../index.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
            <li><a href="../../employees/"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
            <li><a href="../departments/"><i class="fas fa-building"></i> Quản lý phòng ban</a></li>
            <li><a href="index.php" class="active"><i class="fas fa-calendar-check"></i> Quản lý chấm công</a></li>
            <li><a href="../reports/"><i class="fas fa-chart-line"></i> Báo cáo thống kê</a></li>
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
                        <i class="fas fa-edit text-primary"></i> Sửa chấm công
                    </h4>
                    <small class="text-muted">Cập nhật thông tin chấm công</small>
                </div>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
        
        <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div class="form-card">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Nhân viên <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-select" required>
                        <?php foreach($employees as $emp): ?>
                        <option value="<?php echo $emp['id']; ?>" <?php echo $attendance['employee_id'] == $emp['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($emp['employee_code'] . ' - ' . $emp['fullname']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Ngày <span class="text-danger">*</span></label>
                    <input type="date" name="date" class="form-control" required value="<?php echo $attendance['date']; ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Check-in</label>
                        <input type="time" name="check_in" class="form-control" step="1" value="<?php echo $attendance['check_in']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Check-out</label>
                        <input type="time" name="check_out" class="form-control" step="1" value="<?php echo $attendance['check_out']; ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="present" <?php echo $attendance['status'] == 'present' ? 'selected' : ''; ?>>Có mặt</option>
                        <option value="absent" <?php echo $attendance['status'] == 'absent' ? 'selected' : ''; ?>>Vắng mặt</option>
                        <option value="late" <?php echo $attendance['status'] == 'late' ? 'selected' : ''; ?>>Đi trễ</option>
                        <option value="half_day" <?php echo $attendance['status'] == 'half_day' ? 'selected' : ''; ?>>Nửa ngày</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Ghi chú</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Nhập ghi chú"><?php echo htmlspecialchars($attendance['notes']); ?></textarea>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Cập nhật
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Hủy bỏ
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>