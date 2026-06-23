<?php
// import_employees_clean.php - Import sạch sẽ từ máy chấm công (Xử lý trùng hoàn chỉnh)

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';
$port = 4370;

echo "========================================\n";
echo "📥 IMPORT NHÂN VIÊN (SẠCH SẼ)\n";
echo "========================================\n\n";

try {
    // === XÓA DỮ LIỆU CŨ ===
    echo "🔄 Đang xóa dữ liệu cũ...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
    $pdo->exec("TRUNCATE TABLE attendance");
    $pdo->exec("TRUNCATE TABLE employees");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    $pdo->exec("ALTER TABLE employees AUTO_INCREMENT = 1");
    $pdo->exec("ALTER TABLE attendance AUTO_INCREMENT = 1");
    echo "✅ Đã xóa dữ liệu cũ\n\n";
    
    // === KẾT NỐI MÁY CHẤM CÔNG ===
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if (!$zk->connect()) {
        die("❌ Không thể kết nối đến máy chấm công!\n");
    }
    
    echo "✅ Kết nối máy chấm công thành công!\n";
    
    // Lấy danh sách user từ máy
    $users = $zk->getUsers();
    echo "📊 Tìm thấy " . count($users) . " nhân viên trên máy\n\n";
    
    // Tạo phòng ban mặc định
    $pdo->exec("INSERT INTO departments (name, description) VALUES ('Phòng nhân sự', 'Phòng ban mặc định')");
    $department_id = $pdo->lastInsertId();
    echo "📋 Đã tạo phòng ban mặc định (ID: $department_id)\n\n";
    
    // === XỬ LÝ MÃ TRÙNG ===
    $processedCodes = [];
    $finalUsers = [];
    $duplicateCount = [];
    
    // Đếm số lần xuất hiện của mỗi mã
    foreach ($users as $user) {
        $code = trim($user['user_id']);
        if (!empty($code)) {
            if (!isset($duplicateCount[$code])) {
                $duplicateCount[$code] = 1;
            } else {
                $duplicateCount[$code]++;
            }
        }
    }
    
    // Xử lý từng user
    $counter = [];
    foreach ($users as $user) {
        $code = trim($user['user_id']);
        $name = $user['name'];
        
        // Bỏ qua mã rỗng
        if (empty($code)) {
            continue;
        }
        
        // Nếu mã bị trùng (xuất hiện > 1 lần)
        if ($duplicateCount[$code] > 1) {
            // Khởi tạo counter cho mã này
            if (!isset($counter[$code])) {
                $counter[$code] = 1;
            } else {
                $counter[$code]++;
            }
            
            // Tạo mã mới bằng cách thêm số thứ tự
            $newCode = $code . '_' . $counter[$code];
            $finalUsers[] = [
                'code' => $newCode,
                'name' => $name,
                'original_code' => $code
            ];
        } else {
            // Mã không trùng, giữ nguyên
            $finalUsers[] = [
                'code' => $code,
                'name' => $name,
                'original_code' => $code
            ];
        }
    }
    
    // === HIỂN THỊ THÔNG TIN ===
    echo "📊 Sau khi xử lý trùng:\n";
    echo "   ✅ Tổng số nhân viên: " . count($finalUsers) . "\n";
    
    // Hiển thị các mã bị xử lý
    $processedList = [];
    foreach ($finalUsers as $user) {
        if ($user['code'] != $user['original_code']) {
            $processedList[] = "{$user['original_code']} -> {$user['code']} ({$user['name']})";
        }
    }
    
    if (!empty($processedList)) {
        echo "\n🔄 Các mã đã được xử lý trùng:\n";
        foreach ($processedList as $item) {
            echo "   - $item\n";
        }
    }
    echo "\n";
    
    // === IMPORT NHÂN VIÊN ===
    echo "🔄 Đang import nhân viên vào database...\n";
    echo str_repeat("-", 50) . "\n";
    
    $count = 0;
    $errorCount = 0;
    
    foreach ($finalUsers as $user) {
        $code = $user['code'];
        $name = $user['name'];
        $email = $code . '@company.com';
        
        try {
            $insert = $pdo->prepare("
                INSERT INTO employees (employee_code, fullname, email, department_id, position, status, hire_date) 
                VALUES (?, ?, ?, ?, 'Nhân viên', 'active', CURDATE())
            ");
            $insert->execute([$code, $name, $email, $department_id]);
            $count++;
            
            if ($count <= 30) {
                if ($code != $user['original_code']) {
                    echo "✅ Thêm: $code (gốc: {$user['original_code']}) - $name\n";
                } else {
                    echo "✅ Thêm: $code - $name\n";
                }
            }
        } catch (PDOException $e) {
            $errorCount++;
            echo "❌ Lỗi: $code - " . $e->getMessage() . "\n";
        }
    }
    
    if ($count > 30) {
        echo "... và " . ($count - 30) . " nhân viên khác\n";
    }
    
    echo "\n" . str_repeat("-", 50) . "\n";
    echo "📊 KẾT QUẢ:\n";
    echo "   ✅ Đã import: $count nhân viên\n";
    echo "   ❌ Lỗi: $errorCount nhân viên\n";
    echo "========================================\n";
    
    $zk->disconnect();
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>