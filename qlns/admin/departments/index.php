<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

// Xử lý thêm/sửa phòng ban
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $stmt = $pdo->prepare("INSERT INTO departments (name, description) VALUES (?, ?)");
        $stmt->execute([$_POST['name'], $_POST['description']]);
        $success = "Thêm phòng ban thành công!";
    } elseif ($_POST['action'] == 'edit') {
        $stmt = $pdo->prepare("UPDATE departments SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$_POST['name'], $_POST['description'], $_POST['id']]);
        $success = "Cập nhật phòng ban thành công!";
    }
}

// Xóa phòng ban
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: index.php');
    exit();
}

$departments = $pdo->query("SELECT d.*, COUNT(e.id) as employee_count FROM departments d LEFT JOIN employees e ON d.id = e.department_id GROUP BY d.id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý phòng ban</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 500px;
            max-width: 90%;
        }
    </style>
</head>
<body>
<div style="display: flex; min-height: 100vh;">
    <?php include '../sidebar.php'; ?>
    <div style="flex: 1; padding: 20px; margin-left: 250px;">
        <div class="top-bar">
            <h2><i class="fas fa-building"></i> Quản lý phòng ban</h2>
            <button onclick="openModal()" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm phòng ban</button>
        </div>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Tên phòng ban</th><th>Mô tả</th><th>Số nhân viên</th><th>Thao tác</th></tr>
            </thead>
            <tbody>
                <?php foreach($departments as $dept): ?>
                <tr>
                    <td><?php echo $dept['id']; ?></td>
                    <td><?php echo htmlspecialchars($dept['name']); ?></td>
                    <td><?php echo htmlspecialchars($dept['description']); ?></td>
                    <td><?php echo $dept['employee_count']; ?></td>
                    <td>
                        <button onclick="editDept(<?php echo $dept['id']; ?>, '<?php echo htmlspecialchars($dept['name']); ?>', '<?php echo htmlspecialchars($dept['description']); ?>')" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Sửa</button>
                        <a href="?delete=<?php echo $dept['id']; ?>" onclick="return confirm('Xóa phòng ban sẽ ảnh hưởng đến nhân viên?')" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <h3 id="modal-title">Thêm phòng ban</h3>
        <form method="POST" action="">
            <input type="hidden" name="action" id="action" value="add">
            <input type="hidden" name="id" id="dept_id">
            <div class="form-group">
                <label>Tên phòng ban</label>
                <input type="text" name="name" id="dept_name" required>
            </div>
            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" id="dept_desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <button type="button" onclick="closeModal()" class="btn">Hủy</button>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('modal-title').innerText = 'Thêm phòng ban';
    document.getElementById('action').value = 'add';
    document.getElementById('dept_name').value = '';
    document.getElementById('dept_desc').value = '';
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

function editDept(id, name, desc) {
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('modal-title').innerText = 'Sửa phòng ban';
    document.getElementById('action').value = 'edit';
    document.getElementById('dept_id').value = id;
    document.getElementById('dept_name').value = name;
    document.getElementById('dept_desc').value = desc;
}

window.onclick = function(event) {
    if (event.target == document.getElementById('modal')) {
        closeModal();
    }
}
</script>
</body>
</html>