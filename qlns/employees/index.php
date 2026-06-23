<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireLogin();

$stmt = $pdo->query("
    SELECT e.*, d.name as department_name 
    FROM employees e 
    LEFT JOIN departments d ON e.department_id = d.id 
    ORDER BY e.created_at DESC
");
$employees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý nhân viên - HR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .main-content {
            background: #f8f9fa;
            border-radius: 30px 30px 0 0;
            margin-top: 30px;
            padding: 30px;
            min-height: calc(100vh - 80px);
        }
        
        .table-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-active { background: #d4edda; color: #155724; }
        .badge-inactive { background: #f8d7da; color: #721c24; }
        .badge-onleave { background: #fff3cd; color: #856404; }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #999;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <i class="fas fa-users-cog"></i> HR Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="../index.php"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-users"></i> Quản lý nhân viên</a></li>
                <li class="nav-item"><a class="nav-link" href="add.php"><i class="fas fa-user-plus"></i> Thêm nhân viên</a></li>
                <li class="nav-item"><a class="nav-link" href="../admin/logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="main-content">
    <div class="container fade-in">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2">
                    <i class="fas fa-users text-primary"></i> Quản lý nhân viên
                </h2>
                <p class="text-muted">Danh sách tất cả nhân viên trong công ty</p>
            </div>
            <a href="add.php" class="btn btn-primary btn-custom">
                <i class="fas fa-plus-circle"></i> Thêm nhân viên mới
            </a>
        </div>
        
        <!-- Search and Filter -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" class="form-control" placeholder="Tìm kiếm nhân viên...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active">Đang làm</option>
                    <option value="inactive">Nghỉ việc</option>
                    <option value="on_leave">Tạm nghỉ</option>
                </select>
            </div>
            <div class="col-md-3">
                <button class="btn btn-outline-secondary w-100" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Xuất Excel
                </button>
            </div>
        </div>
        
        <!-- Employee Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover" id="employeeTable">
                    <thead>
                        <tr>
                            <th><i class="fas fa-id-card"></i> Mã NV</th>
                            <th><i class="fas fa-user"></i> Họ tên</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> SĐT</th>
                            <th><i class="fas fa-building"></i> Phòng ban</th>
                            <th><i class="fas fa-briefcase"></i> Chức vụ</th>
                            <th><i class="fas fa-money-bill"></i> Lương</th>
                            <th><i class="fas fa-chart-simple"></i> Trạng thái</th>
                            <th><i class="fas fa-cogs"></i> Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($employees as $employee): ?>
                        <tr data-status="<?php echo $employee['status']; ?>">
                            <td>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($employee['employee_code']); ?></span>
                            </td>
                            <td class="fw-bold"><?php echo htmlspecialchars($employee['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($employee['email']); ?></td>
                            <td><?php echo htmlspecialchars($employee['phone']); ?></td>
                            <td><?php echo htmlspecialchars($employee['department_name']); ?></td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                            <td><?php echo number_format($employee['salary'], 0, ',', '.'); ?>đ</td>
                            <td>
                                <?php
                                $statusClass = '';
                                $statusText = '';
                                switch($employee['status']) {
                                    case 'active': $statusClass = 'badge-active'; $statusText = 'Đang làm'; break;
                                    case 'inactive': $statusClass = 'badge-inactive'; $statusText = 'Nghỉ việc'; break;
                                    case 'on_leave': $statusClass = 'badge-onleave'; $statusText = 'Tạm nghỉ'; break;
                                }
                                ?>
                                <span class="badge-status <?php echo $statusClass; ?>">
                                    <i class="fas <?php echo $employee['status'] == 'active' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete()" title="Xóa">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete() {
    return confirm('Bạn có chắc chắn muốn xóa nhân viên này?');
}

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('#employeeTable tbody tr');
    
    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(value) ? '' : 'none';
    });
});

// Status filter
document.getElementById('statusFilter').addEventListener('change', function() {
    let status = this.value;
    let rows = document.querySelectorAll('#employeeTable tbody tr');
    
    rows.forEach(row => {
        if(status === '' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Export to Excel
function exportToExcel() {
    let table = document.getElementById('employeeTable');
    let html = table.outerHTML;
    let url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    let link = document.createElement('a');
    link.href = url;
    link.download = 'employees_<?php echo date('Y-m-d'); ?>.xls';
    link.click();
}
</script>
</body>
</html>