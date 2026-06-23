<?php
// import_attendance_from_machine.php - Import dữ liệu chấm công từ máy

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP của bạn
$port = 4370;

echo "========================================\n";
echo "📥 IMPORT DỮ LIỆU CHẤM CÔNG\n";
echo "========================================\n\n";

try {
    // === KẾT NỐI MÁY CHẤM CÔNG ===
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if (!$zk->connect()) {
        die("❌ Không thể kết nối đến máy chấm công!\n");
    }
    
    echo "✅ Kết nối máy chấm công thành công!\n";
    
    // === LẤY DANH SÁCH NHÂN VIÊN TỪ MÁY ===
    $users = $zk->getUsers();
    $userMap = [];
    foreach ($users as $user) {
        $userMap[$user['user_id']] = $user['name'];
    }
    echo "📊 Số nhân viên trên máy: " . count($users) . "\n\n";
    
    // === LẤY DANH SÁCH NHÂN VIÊN TỪ DATABASE ===
    $stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees");
    $employeeMap = [];
    while ($row = $stmt->fetch()) {
        $employeeMap[$row['employee_code']] = $row['id'];
    }
    echo "👥 Số nhân viên trong database: " . count($employeeMap) . "\n";
    echo "📋 Mã NV trong DB: " . implode(', ', array_keys($employeeMap)) . "\n\n";
    
    // === LẤY DỮ LIỆU CHẤM CÔNG ===
    echo "📊 Đang đọc dữ liệu chấm công từ máy (có thể mất vài phút)...\n";
    $rawLogs = $zk->getAttendance();
    $totalLogs = count($rawLogs);
    echo "📊 Tổng số dòng log thô: " . $totalLogs . "\n\n";
    
    // === GOM NHÓM DỮ LIỆU ===
    echo "🔄 Đang gom nhóm dữ liệu...\n";
    $groupedData = [];
    
    foreach ($rawLogs as $index => $log) {
        $userId = $log['user_id'];
        $timestamp = $log['timestamp'];
        $date = substr($timestamp, 0, 10);
        $time = substr($timestamp, 11, 8);
        
        $key = $userId . '_' . $date;
        
        if (!isset($groupedData[$key])) {
            $groupedData[$key] = [
                'user_id' => $userId,
                'date' => $date,
                'check_in' => $time,
                'check_out' => $time
            ];
        } else {
            if ($time < $groupedData[$key]['check_in']) {
                $groupedData[$key]['check_in'] = $time;
            }
            if ($time > $groupedData[$key]['check_out']) {
                $groupedData[$key]['check_out'] = $time;
            }
        }
        
        // Hiển thị tiến trình
        if (($index + 1) % 10000 == 0) {
            echo "   Đã xử lý: " . ($index + 1) . " / $totalLogs\n";
        }
    }
    
    echo "✅ Sau khi gom nhóm: " . count($groupedData) . " bản ghi chấm công\n\n";
    
    // === IMPORT VÀO DATABASE ===
    echo "🔄 Đang import vào database...\n";
    echo str_repeat("-", 50) . "\n";
    
    $insertCount = 0;
    $updateCount = 0;
    $skipCount = 0;
    
    foreach ($groupedData as $item) {
        $userId = $item['user_id'];
        $date = $item['date'];
        $checkIn = $item['check_in'];
        $checkOut = $item['check_out'];
        
        if (!isset($employeeMap[$userId])) {
            $skipCount++;
            continue;
        }
        
        $employeeId = $employeeMap[$userId];
        
        $checkStmt = $pdo->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
        $checkStmt->execute([$employeeId, $date]);
        $existing = $checkStmt->fetch();
        
        if ($existing) {
            $updateStmt = $pdo->prepare("UPDATE attendance SET check_in = ?, check_out = ? WHERE id = ?");
            $updateStmt->execute([$checkIn, $checkOut, $existing['id']]);
            $updateCount++;
        } else {
            $insertStmt = $pdo->prepare("INSERT INTO attendance (employee_id, date, check_in, check_out, status) VALUES (?, ?, ?, ?, 'present')");
            $insertStmt->execute([$employeeId, $date, $checkIn, $checkOut]);
            $insertCount++;
            
            if ($insertCount <= 20) {
                echo "✅ Thêm: NV $userId - $date | $checkIn -> $checkOut\n";
            }
        }
    }
    
    echo "\n" . str_repeat("-", 50) . "\n";
    echo "📊 KẾT QUẢ:\n";
    echo "   ✅ Thêm mới: $insertCount\n";
    echo "   🔄 Cập nhật: $updateCount\n";
    echo "   ⚠️ Bỏ qua: $skipCount\n";
    echo "========================================\n";
    
    $zk->disconnect();
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>