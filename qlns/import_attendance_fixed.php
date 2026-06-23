<?php
// import_attendance_fixed.php - Import chấm công với mapping chính xác

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';
$port = 4370;

echo "========================================\n";
echo "📥 IMPORT CHẤM CÔNG (FIXED)\n";
echo "========================================\n\n";

try {
    // === LẤY DANH SÁCH NHÂN VIÊN TỪ DATABASE ===
    $stmt = $pdo->query("SELECT id, employee_code, fullname FROM employees");
    $employeeMap = [];
    $employeeMapTrim = [];
    
    while ($row = $stmt->fetch()) {
        $code = trim($row['employee_code']);
        $employeeMap[$code] = $row['id'];
        // Thêm cả bản không trim phòng trường hợp
        $employeeMap[$row['employee_code']] = $row['id'];
    }
    
    echo "👥 Số nhân viên trong database: " . count($employeeMap) . "\n";
    echo "📋 Mã NV trong DB: " . implode(', ', array_keys($employeeMap)) . "\n\n";
    
    // === KẾT NỐI MÁY CHẤM CÔNG ===
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if (!$zk->connect()) {
        die("❌ Không thể kết nối đến máy chấm công!\n");
    }
    
    echo "✅ Kết nối máy chấm công thành công!\n\n";
    
    // === LẤY DANH SÁCH USER TỪ MÁY ===
    $users = $zk->getUsers();
    $userMap = [];
    foreach ($users as $user) {
        $userMap[$user['user_id']] = $user['name'];
    }
    echo "📊 Số nhân viên trên máy: " . count($users) . "\n\n";
    
    // === LẤY DỮ LIỆU CHẤM CÔNG ===
    echo "📊 Đang đọc dữ liệu chấm công...\n";
    $rawLogs = $zk->getAttendance();
    $totalLogs = count($rawLogs);
    echo "📊 Tổng số dòng log thô: " . $totalLogs . "\n\n";
    
    // === GOM NHÓM ===
    echo "🔄 Đang gom nhóm...\n";
    $groupedData = [];
    
    foreach ($rawLogs as $index => $log) {
        $userId = trim($log['user_id']);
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
    
    // === KIỂM TRA MAPPING ===
    echo "🔍 KIỂM TRA MAPPING:\n";
    echo "----------------------------------------\n";
    
    $missingUsers = [];
    $foundUsers = [];
    
    foreach ($groupedData as $item) {
        $userId = $item['user_id'];
        if (isset($employeeMap[$userId])) {
            $foundUsers[] = $userId;
        } else {
            $missingUsers[$userId] = true;
        }
    }
    
    echo "✅ Tìm thấy: " . count(array_unique($foundUsers)) . " mã NV khớp\n";
    echo "❌ Không tìm thấy: " . count($missingUsers) . " mã NV\n";
    
    if (!empty($missingUsers)) {
        echo "\n⚠️ DANH SÁCH MÃ KHÔNG KHỚP:\n";
        foreach (array_keys($missingUsers) as $missing) {
            echo "   - '$missing'\n";
        }
    }
    
    echo "\n" . str_repeat("=", 50) . "\n";
    
    // === IMPORT ===
    echo "🔄 Đang import vào database...\n";
    echo "----------------------------------------\n";
    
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
    
    echo "\n----------------------------------------\n";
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