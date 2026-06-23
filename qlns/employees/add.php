<?php
require_once '../config/database.php';
include '../includes/header.php';

// Lấy danh sách phòng ban
$stmt = $pdo->query("SELECT * FROM departments");
$departments = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $employee_code = $_POST['employee_code'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $department_id = $_POST['department_id'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $hire_date = $_POST['hire_date'];
    
    try {
        $sql = "INSERT INTO employees (employee_code, fullname, email, phone, address, department_id, position, salary, hire_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$employee_code, $fullname, $email, $phone, $address, $department_id, $position, $salary, $hire_date]);
        
        echo '<div class="alert alert-success">Thêm nhân viên thành công!</div>';
    } catch(PDOException $e) {
        echo '<div class="alert alert-error">Lỗi: ' . $e->getMessage() . '</div>';
    }
}
?>

<h2>Thêm nhân viên mới</h2>

<form method="POST" action="">
    <div class="form-group">
        <label>Mã nhân viên *</label>
        <input type="text" name="employee_code" required>
    </div>
    
    <div class="form-group">
        <label>Họ tên *</label>
        <input type="text" name="fullname" required>
    </div>
    
    <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" required>
    </div>
    
    <div class="form-group">
        <label>Số điện thoại</label>
        <input type="text" name="phone">
    </div>
    
    <div class="form-group">
        <label>Địa chỉ</label>
        <textarea name="address" rows="3"></textarea>
    </div>
    
    <div class="form-group">
        <label>Phòng ban</label>
        <select name="department_id">
            <option value="">Chọn phòng ban</option>
            <?php foreach($departments as $dept): ?>
            <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Chức vụ</label>
        <input type="text" name="position">
    </div>
    
    <div class="form-group">
        <label>Lương (VNĐ)</label>
        <input type="number" name="salary" step="1000000">
    </div>
    
    <div class="form-group">
        <label>Ngày vào làm</label>
        <input type="date" name="hire_date">
    </div>
    
    <button type="submit" class="btn btn-primary">Lưu nhân viên</button>
    <a href="index.php" class="btn">Hủy bỏ</a>
</form>

<?php include '../includes/footer.php'; ?>