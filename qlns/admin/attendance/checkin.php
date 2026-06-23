<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

// === KHAI BÁO USE Ở ĐẦU FILE ===
require_once __DIR__ . '/../../vendor/autoload.php';
use MshadyDev\ZKTeco\ZKTeco;

requireLogin();

// Khởi tạo biến user_role
$user_role = $_SESSION['user_role'] ?? 'user';

$message = '';
$message_type = '';
$sync_success = false;

// === XỬ LÝ ĐỒNG BỘ TỪ MÁY CHẤM CÔNG ===
if (isset($_POST['sync_from_machine'])) {
    $ip = '192.168.0.24';
    $port = 4370;
    
    try {
        $zk = new ZKTeco($ip, $port, 60, 0);
        
        if ($zk->connect()) {
            // Lấy tất cả dữ liệu chấm công từ máy
            $attendance = $zk->getAttendance();
            $today = date('Y-m-d');
            $count = 0;
            
            // Lấy mapping nhân viên
            $stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees");
            $employeeMap = [];
            $employeeNameMap = [];
            while ($row = $stmt->fetch()) {
                $employeeMap[$row['employee_code']] = $row['id'];
                $employeeNameMap[$row['employee_code']] = $row['fullname'];
            }
            
            // Lấy danh sách nhân viên từ máy để có tên
            $users = $zk->getUsers();
            $userNameMap = [];
            foreach ($users as $user) {
                $userNameMap[$user['user_id']] = $user['name'];
            }
            
            // Gom nhóm dữ liệu theo ngày và nhân viên
            $groupedData = [];
            foreach ($attendance as $record) {
                $userId = $record['user_id'];
                $timestamp = $record['timestamp'];
                $date = substr($timestamp, 0, 10);
                $time = substr($timestamp, 11, 8);
                
                // Chỉ lấy dữ liệu hôm nay
                if ($date != $today) continue;
                
                // Kiểm tra nhân viên có tồn tại trong DB không
                if (!isset($employeeMap[$userId])) {
                    // Nếu chưa có, thêm tạm vào bảng employees
                    $name = $userNameMap[$userId] ?? 'NV_' . $userId;
                    $insertEmp = $pdo->prepare("
                        INSERT INTO employees (employee_code, fullname, email, department_id, position, status, hire_date) 
                        VALUES (?, ?, ?, 1, 'Nhân viên', 'active', CURDATE())
                    ");
                    $insertEmp->execute([$userId, $name, $userId . '@company.com']);
                    $employeeMap[$userId] = $pdo->lastInsertId();
                    $employeeNameMap[$userId] = $name;
                }
                
                $key = $userId . '_' . $date;
                if (!isset($groupedData[$key])) {
                    $groupedData[$key] = [
                        'user_id' => $userId,
                        'date' => $date,
                        'logs' => []
                    ];
                }
                $groupedData[$key]['logs'][] = $time;
            }
            
            // Xóa dữ liệu cũ trong ngày
            $pdo->prepare("DELETE FROM attendance WHERE date = ?")->execute([$today]);
            
            // Lưu dữ liệu mới
            foreach ($groupedData as $item) {
                $userId = $item['user_id'];
                $date = $item['date'];
                $logs = $item['logs'];
                sort($logs); // Sắp xếp thời gian
                
                $employeeId = $employeeMap[$userId];
                
                // Lưu từng lần quét
                foreach ($logs as $time) {
                    $insert = $pdo->prepare("
                        INSERT INTO attendance (employee_id, date, check_in, check_out, status) 
                        VALUES (?, ?, ?, ?, 'present')
                    ");
                    $insert->execute([$employeeId, $date, $time, NULL]);
                    $count++;
                }
                
                // Nếu có 2 lần quét trở lên, cập nhật check_out cho lần đầu
                if (count($logs) >= 2) {
                    $stmt = $pdo->prepare("
                        SELECT id FROM attendance WHERE employee_id = ? AND date = ? ORDER BY check_in ASC
                    ");
                    $stmt->execute([$employeeId, $date]);
                    $records = $stmt->fetchAll();
                    
                    if (count($records) >= 2) {
                        $update = $pdo->prepare("
                            UPDATE attendance SET check_out = ? WHERE id = ?
                        ");
                        $update->execute([$logs[1], $records[0]['id']]);
                    }
                }
            }
            
            $zk->disconnect();
            $message = "Đã đồng bộ $count bản ghi chấm công từ máy!";
            $message_type = 'success';
            $sync_success = true;
        } else {
            $message = "Không thể kết nối đến máy chấm công!";
            $message_type = 'danger';
        }
    } catch (Exception $e) {
        $message = "Lỗi: " . $e->getMessage();
        $message_type = 'danger';
    }
}

// Lấy danh sách nhân viên
$stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees WHERE status = 'active' ORDER BY fullname");
$employees = $stmt->fetchAll();

// Lấy danh sách chấm công hôm nay từ DATABASE - HIỂN THỊ TẤT CẢ LẦN QUÉT
$today = date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT a.*, e.employee_code, e.fullname, e.position
    FROM attendance a 
    INNER JOIN employees e ON a.employee_id = e.id 
    WHERE a.date = ? 
    ORDER BY e.fullname ASC, a.check_in ASC
");
$stmt->execute([$today]);
$today_attendances = $stmt->fetchAll();

// Gom nhóm theo nhân viên để hiển thị như Wise Eye
$groupedDisplay = [];
foreach ($today_attendances as $att) {
    $key = $att['employee_id'];
    if (!isset($groupedDisplay[$key])) {
        $groupedDisplay[$key] = [
            'employee_code' => $att['employee_code'],
            'fullname' => $att['fullname'],
            'logs' => []
        ];
    }
    $groupedDisplay[$key]['logs'][] = [
        'check_in' => $att['check_in'],
        'check_out' => $att['check_out'],
        'status' => $att['status']
    ];
}

// Lấy số lượng từ máy
$machine_count = 0;
try {
    $zk_check = new ZKTeco('192.168.0.24', 4370, 60, 0);
    if ($zk_check->connect()) {
        $attendance_logs = $zk_check->getAttendance();
        foreach ($attendance_logs as $log) {
            $date = substr($log['timestamp'], 0, 10);
            if ($date == $today) {
                $machine_count++;
            }
        }
        $zk_check->disconnect();
    }
} catch (Exception $e) {}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check-in/Out - HR System</title>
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
        }
        
        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .sidebar-header i { font-size: 48px; margin-bottom: 10px; }
        .sidebar-header h3 { font-size: 1.5rem; font-weight: 700; }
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
        
        .checkin-card, .list-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .time-display {
            font-size: 48px;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: monospace;
        }
        
        .date-display {
            font-size: 18px;
            color: #7f8c8d;
        }
        
        .btn-check {
            padding: 15px 30px;
            font-size: 18px;
            font-weight: 600;
            border-radius: 12px;
        }
        
        .btn-sync {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-sync:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40,167,69,0.3);
            color: white;
        }
        
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-present { background: #d4edda; color: #155724; }
        .badge-late { background: #fff3cd; color: #856404; }
        .badge-absent { background: #f8d7da; color: #721c24; }
        
        .stat-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
        }
        
        .stat-box .number {
            font-size: 28px;
            font-weight: 800;
            color: #667eea;
        }
        
        .stat-box .label {
            font-size: 13px;
            color: #7f8c8d;
        }
        
        .time-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            margin: 2px;
        }
        
        .time-in {
            background: #d4edda;
            color: #155724;
        }
        
        .time-out {
            background: #f8d7da;
            color: #721c24;
        }
        
        .time-unknown {
            background: #e9ecef;
            color: #495057;
        }
        
        .wise-eye-table {
            font-size: 14px;
        }
        
        .wise-eye-table th {
            background: #2c3e50;
            color: white;
            font-weight: 600;
            padding: 10px;
        }
        
        .wise-eye-table td {
            padding: 10px;
            vertical-align: middle;
        }
        
        .wise-eye-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .wise-eye-table tr:hover {
            background: #e3f2fd;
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
            <i class="fas fa-fingerprint"></i>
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
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-fingerprint text-primary"></i> Check-in / Check-out
                </h4>
                <div>
                    <span class="badge bg-info me-2 p-2">
                        <i class="fas fa-clock"></i> Máy chấm công: <?php echo $machine_count; ?> lượt
                    </span>
                    <form method="POST" action="" style="display: inline;">
                        <button type="submit" name="sync_from_machine" class="btn-sync">
                            <i class="fas fa-sync-alt"></i> Đồng bộ từ máy
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : ($message_type == 'warning' ? 'exclamation-triangle' : 'times-circle'); ?>"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Time Display -->
        <div class="checkin-card text-center">
            <div class="time-display" id="currentTime"></div>
            <div class="date-display" id="currentDate"></div>
            <hr>
            
            <!-- Thống kê nhanh -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="number"><?php echo count($today_attendances); ?></div>
                        <div class="label">Tổng lượt quét</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="number text-success"><?php echo count($groupedDisplay); ?></div>
                        <div class="label">Nhân viên đã chấm</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="number text-warning"><?php echo $machine_count; ?></div>
                        <div class="label">Dữ liệu từ máy</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-box">
                        <div class="number text-danger"><?php echo count($employees) - count($groupedDisplay); ?></div>
                        <div class="label">Chưa chấm công</div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Chọn nhân viên</label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">-- Chọn nhân viên --</option>
                                <?php foreach($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>">
                                    <?php echo htmlspecialchars($emp['employee_code'] . ' - ' . $emp['fullname']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-flex gap-3">
                            <button type="submit" name="action" value="checkin" class="btn btn-success btn-check flex-grow-1">
                                <i class="fas fa-sign-in-alt"></i> Check-in
                            </button>
                            <button type="submit" name="action" value="checkout" class="btn btn-danger btn-check flex-grow-1">
                                <i class="fas fa-sign-out-alt"></i> Check-out
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Today's Attendance List - Wise Eye Style -->
        <div class="list-card">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-list"></i> Danh sách chấm công hôm nay (<?php echo date('d/m/Y'); ?>)
                <span class="badge bg-success ms-2"><?php echo count($groupedDisplay); ?> nhân viên</span>
            </h5>
            
            <div class="table-responsive">
                <table class="table wise-eye-table">
                    <thead>
                        <tr>
                            <th>Mã NV</th>
                            <th>Họ tên</th>
                            <th>Lần 1</th>
                            <th>Lần 2</th>
                            <th>Lần 3</th>
                            <th>Lần 4</th>
                            <th>Lần 5</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($groupedDisplay) > 0): ?>
                            <?php foreach($groupedDisplay as $employee): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($employee['employee_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($employee['fullname']); ?></td>
                                <?php 
                                $logs = $employee['logs'];
                                $total_logs = count($logs);
                                $display_logs = array_slice($logs, 0, 5);
                                $has_more = $total_logs > 5;
                                
                                // Hiển thị các lần quét
                                for ($i = 0; $i < 5; $i++) {
                                    echo '<td>';
                                    if (isset($display_logs[$i])) {
                                        $log = $display_logs[$i];
                                        $time = substr($log['check_in'], 0, 5);
                                        $type = ($i % 2 == 0) ? 'time-in' : 'time-out';
                                        echo '<span class="time-badge ' . $type . '">';
                                        echo '<i class="fas fa-' . ($i % 2 == 0 ? 'sign-in-alt' : 'sign-out-alt') . '"></i> ';
                                        echo $time;
                                        echo '</span>';
                                    } else {
                                        echo '<span class="text-muted">--:--</span>';
                                    }
                                    echo '</td>';
                                }
                                ?>
                                <td>
                                    <?php
                                    // Xác định trạng thái cuối cùng
                                    $last_status = end($logs)['status'] ?? 'unknown';
                                    if ($last_status == 'present') {
                                        echo '<span class="badge-status badge-present"><i class="fas fa-check-circle"></i> Có mặt</span>';
                                    } elseif ($last_status == 'late') {
                                        echo '<span class="badge-status badge-late"><i class="fas fa-clock"></i> Đi trễ</span>';
                                    } elseif ($last_status == 'absent') {
                                        echo '<span class="badge-status badge-absent"><i class="fas fa-times-circle"></i> Vắng</span>';
                                    } else {
                                        echo '<span class="badge-status badge-absent"><i class="fas fa-question-circle"></i> Chưa chấm</span>';
                                    }
                                    
                                    if ($has_more) {
                                        echo ' <small class="text-muted">(+' . ($total_logs - 5) . ')</small>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted d-block mb-3"></i>
                                    <p class="text-muted mb-0">Chưa có dữ liệu chấm công hôm nay</p>
                                    <small class="text-muted">Hãy click nút "Đồng bộ từ máy chấm công" để lấy dữ liệu từ máy</small>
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
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('vi-VN');
            const dateString = now.toLocaleDateString('vi-VN', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('currentTime').innerHTML = timeString;
            document.getElementById('currentDate').innerHTML = dateString;
        }
        
        updateTime();
        setInterval(updateTime, 1000);
        
        // Tự động đóng alert sau 5s
        setTimeout(function() {
            document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>