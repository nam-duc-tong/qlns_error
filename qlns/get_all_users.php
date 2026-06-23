<?php
// get_all_users.php - Lấy danh sách nhân viên từ máy chấm công

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP của bạn
$port = 4370;

echo "========================================\n";
echo "📋 DANH SÁCH NHÂN VIÊN TỪ MÁY CHẤM CÔNG\n";
echo "========================================\n\n";

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        $users = $zk->getUsers();
        
        echo "📊 Tổng số: " . count($users) . " nhân viên\n";
        echo "========================================\n\n";
        
        // Hiển thị bảng
        echo sprintf("%-10s | %-30s | %-10s\n", "Mã NV", "Họ tên", "UID");
        echo str_repeat("-", 55) . "\n";
        
        foreach ($users as $user) {
            $userId = $user['user_id'];  // Key đúng là 'user_id'
            $name = $user['name'];
            $uid = $user['uid'];
            echo sprintf("%-10s | %-30s | %-10s\n", $userId, $name, $uid);
        }
        
        echo "\n========================================\n";
        
        // Tạo SQL cập nhật
        echo "\n📝 SQL CẬP NHẬT MÃ NHÂN VIÊN:\n";
        echo "----------------------------------------\n";
        echo "-- Chạy các câu lệnh sau trong phpMyAdmin:\n\n";
        
        foreach ($users as $user) {
            $userId = $user['user_id'];
            $name = addslashes($user['name']);
            echo "UPDATE employees SET employee_code = '$userId' WHERE fullname = '$name';\n";
        }
        
        $zk->disconnect();
        
    } else {
        echo "❌ Không thể kết nối!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>