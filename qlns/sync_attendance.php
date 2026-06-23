<?php
// sync_attendance.php - Đồng bộ dữ liệu chấm công (Đã sửa key)

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP của bạn
$port = 4370;

echo "========================================\n";
echo "🔄 ĐỒNG BỘ DỮ LIỆU CHẤM CÔNG\n";
echo "========================================\n\n";

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if (!$zk->connect()) {
        die("❌ Không thể kết nối!\n");
    }

    echo "✅ Kết nối thành công!\n";
    echo "📟 Thiết bị: " . $zk->getDeviceName() . "\n\n";

    // Lấy dữ liệu chấm công
    echo "📊 Đang đọc dữ liệu...\n";
    $rawLogs = $zk->getAttendance();
    $totalLogs = count($rawLogs);
    echo "📊 Tổng số dòng log: " . $totalLogs . "\n\n";

    // Gom nhóm dữ liệu
    $groupedData = [];
    
    foreach ($rawLogs as $index => $log) {
        // Dùng key 'user_id' (từ debug attendance trước đó)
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
        
        if (($index + 1) % 10000 == 0) {
            echo "   Đã xử lý: " . ($index + 1) . " / $totalLogs\n";
        }
    }
    
    echo "✅ Sau khi gom nhóm: " . count($groupedData) . " bản ghi\n\n";

    // Lấy danh sách nhân viên từ database
    $stmt = $pdo->query("SELECT id, employee_code FROM employees");
    $employeeMap = [];
    while ($row = $stmt->fetch()) {
        $employeeMap[$row['employee_code']] = $row['id'];
    }
    
    echo "👥 Số nhân viên trong DB: " . count($employeeMap) . "\n";
    echo "📋 Mã NV trong DB: " . implode(', ', array_keys($employeeMap)) . "\n\n";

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
        
        if ($checkStmt->fetch()) {
            $updateStmt = $pdo->prepare("UPDATE attendance SET check_in = ?, check_out = ? WHERE employee_id = ? AND date = ?");
            $updateStmt->execute([$checkIn, $checkOut, $employeeId, $date]);
            $updateCount++;
        } else {
            $insertStmt = $pdo->prepare("INSERT INTO attendance (employee_id, date, check_in, check_out, status) VALUES (?, ?, ?, ?, 'present')");
            $insertStmt->execute([$employeeId, $date, $checkIn, $checkOut]);
            $insertCount++;
        }
    }

    echo "\n========================================\n";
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