<?php
// sync_debug.php - Debug đồng bộ từ máy chấm công

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP máy chấm công
$port = 4370;

echo "========================================\n";
echo "🔍 DEBUG ĐỒNG BỘ CHẤM CÔNG\n";
echo "========================================\n\n";

try {
    // 1. Kiểm tra kết nối
    echo "1️⃣ Kiểm tra kết nối đến máy chấm công...\n";
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if (!$zk->connect()) {
        die("❌ Không thể kết nối đến máy chấm công!\n");
    }
    echo "✅ Kết nối thành công!\n\n";
    
    // 2. Lấy danh sách nhân viên từ máy
    echo "2️⃣ Lấy danh sách nhân viên từ máy...\n";
    $users = $zk->getUsers();
    echo "   👥 Tổng số nhân viên trên máy: " . count($users) . "\n";
    
    // Tạo mapping
    $userMap = [];
    foreach ($users as $user) {
        $userMap[$user['user_id']] = $user['name'];
    }
    echo "   ✅ Đã tạo mapping\n\n";
    
    // 3. Lấy danh sách nhân viên từ database
    echo "3️⃣ Lấy danh sách nhân viên từ database...\n";
    $stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees");
    $employeeMap = [];
    while ($row = $stmt->fetch()) {
        $employeeMap[$row['employee_code']] = $row['id'];
    }
    echo "   👥 Số nhân viên trong DB: " . count($employeeMap) . "\n\n";
    
    // 4. Lấy dữ liệu chấm công
    echo "4️⃣ Lấy dữ liệu chấm công từ máy...\n";
    $attendance = $zk->getAttendance();
    $today = date('Y-m-d');
    $today_logs = [];
    
    foreach ($attendance as $log) {
        $date = substr($log['timestamp'], 0, 10);
        if ($date == $today) {
            $today_logs[] = $log;
        }
    }
    echo "   📊 Tổng số bản ghi chấm công hôm nay: " . count($today_logs) . "\n\n";
    
    // 5. Kiểm tra mapping
    echo "5️⃣ Kiểm tra mapping...\n";
    $matched = 0;
    $unmatched = 0;
    $unmatched_list = [];
    
    foreach ($today_logs as $log) {
        $userId = $log['user_id'];
        if (isset($employeeMap[$userId])) {
            $matched++;
        } else {
            $unmatched++;
            $unmatched_list[] = $userId;
        }
    }
    
    echo "   ✅ Khớp: $matched bản ghi\n";
    echo "   ❌ Không khớp: $unmatched bản ghi\n";
    
    if ($unmatched > 0) {
        echo "   ⚠️ Các mã không khớp: " . implode(', ', array_unique($unmatched_list)) . "\n";
    }
    echo "\n";
    
    // 6. Đồng bộ dữ liệu
    echo "6️⃣ Đồng bộ dữ liệu vào database...\n";
    $insertCount = 0;
    $skipCount = 0;
    
    foreach ($today_logs as $log) {
        $userId = $log['user_id'];
        $timestamp = $log['timestamp'];
        $date = substr($timestamp, 0, 10);
        $time = substr($timestamp, 11, 8);
        
        if (!isset($employeeMap[$userId])) {
            $skipCount++;
            continue;
        }
        
        $employeeId = $employeeMap[$userId];
        
        // Kiểm tra đã tồn tại chưa
        $check = $pdo->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
        $check->execute([$employeeId, $date]);
        
        if (!$check->fetch()) {
            $insert = $pdo->prepare("
                INSERT INTO attendance (employee_id, date, check_in, status) 
                VALUES (?, ?, ?, 'present')
            ");
            $insert->execute([$employeeId, $date, $time]);
            $insertCount++;
            echo "   ✅ Thêm: NV $userId - $date $time\n";
        }
    }
    
    echo "\n   📊 Kết quả đồng bộ:\n";
    echo "   ✅ Thêm mới: $insertCount bản ghi\n";
    echo "   ⏭️ Bỏ qua: $skipCount bản ghi\n";
    
    $zk->disconnect();
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " - Line: " . $e->getLine() . "\n";
}
?>