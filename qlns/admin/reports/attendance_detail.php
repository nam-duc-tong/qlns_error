<?php
// admin/reports/attendance_detail.php
require_once '../../config/database.php';
require_once '../../config/session.php';
requireLogin();

$month = $_GET['month'] ?? date('m');
$year = $_GET['year'] ?? date('Y');

$sql = "SELECT 
            e.employee_code, 
            e.fullname, 
            d.name as department_name, 
            e.position,
            a.date,
            a.check_in,
            a.check_out,
            TIMESTAMPDIFF(MINUTE, a.check_in, a.check_out) / 60 as total_hours
        FROM attendance a
        JOIN employees e ON a.employee_id = e.id
        LEFT JOIN departments d ON e.department_id = d.id
        WHERE MONTH(a.date) = ? AND YEAR(a.date) = ?
        ORDER BY e.fullname, a.date";

$stmt = $pdo->prepare($sql);
$stmt->execute([$month, $year]);
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo chấm công chi tiết</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .report-container { padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        table { font-size: 13px; }
        .table th { background: #f8f9fa; position: sticky; top: 0; }
    </style>
</head>
<body>
<div class="report-container">
    <div class="header">
        <h3><i class="fas fa-calendar-alt"></i> BÁO CÁO CHẤM CÔNG CHI TIẾT</h3>
        <p>Tháng <?= $month ?> / <?= $year ?></p>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Mã NV</th><th>Họ tên</th><th>Phòng ban</th><th>Chức vụ</th>
                    <th>Ngày</th><th>Vào</th><th>Ra</th><th>Tổng giờ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data as $row): ?>
                <tr>
                    <td><?= $row['employee_code'] ?> </td>
                    <td><?= $row['fullname'] ?> </td>
                    <td><?= $row['department_name'] ?> </td>
                    <td><?= $row['position'] ?> </td>
                    <td><?= date('d/m/Y', strtotime($row['date'])) ?> </td>
                    <td><?= $row['check_in'] ?? '--:--' ?> </td>
                    <td><?= $row['check_out'] ?? '--:--' ?> </td>
                    <td class="fw-bold"><?= number_format($row['total_hours'], 2) ?> </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> In báo cáo</button>
        <a href="index.php" class="btn btn-secondary">Quay lại</a>
    </div>
</div>
</body>
</html>