<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$id = $_GET['id'] ?? 0;

// Lấy thông tin nhân viên
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: index.php');
    exit();
}

// Lấy danh sách phòng ban
$stmt = $pdo->query("SELECT * FROM departments");
$departments = $stmt->fetchAll();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $department_id = $_POST['department_id'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $status = $_POST['status'];
    
    // === KIỂM TRA DEPARTMENT_ID CÓ HỢP LỆ KHÔNG ===
    if (!empty($department_id)) {
        $checkDept = $pdo->prepare("SELECT id FROM departments WHERE id = ?");
        $checkDept->execute([$department_id]);
        if (!$checkDept->fetch()) {
            $error = 'Phòng ban không tồn tại trong hệ thống!';
        }
    } else {
        // Nếu không chọn phòng ban, set NULL
        $department_id = NULL;
    }
    
    if (empty($error)) {
        try {
            $sql = "UPDATE employees SET fullname=?, email=?, phone=?, address=?, department_id=?, position=?, salary=?, status=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$fullname, $email, $phone, $address, $department_id, $position, $salary, $status, $id]);
            
            $success = 'Cập nhật thông tin nhân viên thành công!';
            
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
            $stmt->execute([$id]);
            $employee = $stmt->fetch();
        } catch(PDOException $e) {
            $error = 'Lỗi: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa thông tin nhân viên - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .nav-link {
            font-weight: 500;
            margin: 0 5px;
            transition: all 0.3s;
            position: relative;
        }
        
        .nav-link:hover {
            transform: translateY(-2px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        /* Main Content */
        .main-content {
            background: #f8f9fa;
            border-radius: 30px 30px 0 0;
            margin-top: 30px;
            padding: 30px;
            min-height: calc(100vh - 80px);
        }
        
        /* Form Container */
        .form-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
            background-size: 200% 100%;
            animation: gradientMove 3s ease infinite;
        }
        
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .form-header .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 32px;
            color: white;
            font-weight: 700;
        }
        
        .form-header h3 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .form-header .employee-code {
            color: #7f8c8d;
            font-size: 14px;
            background: #f0f0f0;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .form-label .required {
            color: #e74c3c;
            margin-left: 3px;
        }
        
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
        
        .form-control:disabled {
            background: #f8f9fa;
            cursor: not-allowed;
        }
        
        .form-control.is-valid {
            border-color: #28a745;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
        }
        
        .input-group-text {
            background: #f8f9fa;
            border: 2px solid #e0e0e0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #7f8c8d;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }
        
        .input-group .form-control:focus {
            border-left: none;
        }
        
        .btn-custom {
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
            font-size: 15px;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
        }
        
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #5a6fd6, #6a4299);
            color: white;
        }
        
        .btn-secondary-custom {
            background: #e74c3c;
            color: white;
            border: none;
        }
        
        .btn-secondary-custom:hover {
            background: #c0392b;
            color: white;
        }
        
        .btn-outline-custom {
            background: white;
            color: #7f8c8d;
            border: 2px solid #e0e0e0;
        }
        
        .btn-outline-custom:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-on_leave {
            background: #fff3cd;
            color: #856404;
        }
        
        .alert-custom {
            border-radius: 12px;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-custom i {
            font-size: 20px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 20px;
            }
            
            .form-header .avatar {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #5a6fd6, #6a4299);
        }
        
        /* Print Styles */
        @media print {
            .navbar, .btn, .no-print {
                display: none !important;
            }
            .main-content {
                background: white;
                padding: 0;
                margin: 0;
            }
            .form-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="../../qlns/index.php">
            <i class="fas fa-users-cog"></i> HR Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../qlns/index.php">
                        <i class="fas fa-home"></i> Trang chủ
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">
                        <i class="fas fa-users"></i> Nhân viên
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../admin/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="main-content">
    <div class="container fade-in">
        <!-- Alerts -->
        <?php if($success): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle text-success"></i>
                <span><?php echo $success; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle text-danger"></i>
                <span><?php echo $error; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Form -->
        <div class="form-container" data-aos="fade-up">
            <div class="form-header">
                <div class="avatar">
                    <?php echo strtoupper(substr($employee['fullname'], 0, 1)); ?>
                </div>
                <h3>Sửa thông tin nhân viên</h3>
                <span class="employee-code">
                    <i class="fas fa-id-card"></i> Mã: <?php echo htmlspecialchars($employee['employee_code']); ?>
                </span>
                <span class="status-badge status-<?php echo $employee['status']; ?> ms-2">
                    <?php echo $employee['status'] == 'active' ? 'Đang làm' : ($employee['status'] == 'inactive' ? 'Nghỉ việc' : 'Tạm nghỉ'); ?>
                </span>
            </div>
            
            <form method="POST" action="">
                <div class="row">
                    <!-- Mã nhân viên (disabled) -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-id-card me-1 text-primary"></i> Mã nhân viên
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($employee['employee_code']); ?>" disabled>
                        </div>
                    </div>
                    
                    <!-- Họ tên -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-user me-1 text-primary"></i> Họ tên <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="fullname" class="form-control" required value="<?php echo htmlspecialchars($employee['fullname']); ?>">
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope me-1 text-primary"></i> Email <span class="required">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($employee['email']); ?>">
                        </div>
                    </div>
                    
                    <!-- Số điện thoại -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-phone me-1 text-primary"></i> Số điện thoại
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($employee['phone']); ?>">
                        </div>
                    </div>
                    
                    <!-- Địa chỉ -->
                    <div class="col-12 mb-3">
                        <label class="form-label">
                            <i class="fas fa-home me-1 text-primary"></i> Địa chỉ
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($employee['address']); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Phòng ban -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-building me-1 text-primary"></i> Phòng ban
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-building"></i></span>
                            <select name="department_id" class="form-select">
                                <option value="">Chọn phòng ban</option>
                                <?php foreach($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>" <?php echo $employee['department_id'] == $dept['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($dept['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Chức vụ -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-briefcase me-1 text-primary"></i> Chức vụ
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                            <input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($employee['position']); ?>" placeholder="Nhập chức vụ">
                        </div>
                    </div>
                    
                    <!-- Lương -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-money-bill-wave me-1 text-primary"></i> Lương (VNĐ)
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-money-bill-wave"></i></span>
                            <input type="number" name="salary" class="form-control" step="1000000" value="<?php echo $employee['salary']; ?>" placeholder="0">
                            <span class="input-group-text">VNĐ</span>
                        </div>
                    </div>
                    
                    <!-- Trạng thái -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-chart-simple me-1 text-primary"></i> Trạng thái
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-chart-simple"></i></span>
                            <select name="status" class="form-select">
                                <option value="active" <?php echo $employee['status'] == 'active' ? 'selected' : ''; ?>>Đang làm</option>
                                <option value="inactive" <?php echo $employee['status'] == 'inactive' ? 'selected' : ''; ?>>Nghỉ việc</option>
                                <option value="on_leave" <?php echo $employee['status'] == 'on_leave' ? 'selected' : ''; ?>>Tạm nghỉ</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="row mt-4">
                    <div class="col-12 d-flex gap-3 justify-content-end">
                        <a href="index.php" class="btn btn-outline-custom btn-custom">
                            <i class="fas fa-times"></i> Hủy bỏ
                        </a>
                        <button type="submit" class="btn btn-primary-custom btn-custom">
                            <i class="fas fa-save"></i> Cập nhật
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center text-muted">
                <i class="fas fa-copyright"></i> 2024 Hệ thống quản lý nhân sự | Design with <i class="fas fa-heart text-danger"></i> by HR Team
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
    
    // Auto dismiss alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
</script>
</body>
</html>