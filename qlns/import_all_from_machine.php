<?php
// import_all_from_machine.php - Import TOÀN BỘ dữ liệu từ máy chấm công

require_once 'config/database.php';
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP máy của bạn
$port = 4370;

echo "========================================\n";
echo "📥 IMPORT TOÀN BỘ DỮ LIỆU TỪ MÁY\n";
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
    echo "📊 Tìm thấy " . count($users) . " nhân viên trên máy\n\n";
    
    // === LẤY DEPARTMENT ID ===
    $stmt = $pdo->query("SELECT id FROM departments LIMIT 1");
    $dept = $stmt->fetch();
    $department_id = $dept['id'];
    
    // === IMPORT NHÂN VIÊN (GIỮ NGUYÊN MÃ) ===
    echo "🔄 Đang import nhân viên (giữ nguyên mã gốc)...\n";
    echo str_repeat("-", 50) . "\n";
    
    $employeeCount = 0;
    $employeeMap = []; // Lưu mapping giữa user_id và employee_id
    
    foreach ($users as $user) {
        $code = $user['user_id'];  // Giữ nguyên mã gốc
        $name = $user['name'];
        $email = $code . '@company.com';
        
        try {
            $insert = $pdo->prepare("
                INSERT INTO employees (employee_code, fullname, email, department_id, position, status, hire_date) 
                VALUES (?, ?, ?, ?, 'Nhân viên', 'active', CURDATE())
            ");
            $insert->execute([$code, $name, $email, $department_id]);
            $employeeId = $pdo->lastInsertId();
            $employeeMap[$code] = $employeeId;
            $employeeCount++;
            
            if ($employeeCount <= 30) {
                echo "✅ Thêm: $code - $name\n";
            }
        } catch (PDOException $e) {
            echo "❌ Lỗi: $code - " . $e->getMessage() . "\n";
        }
    }
    
    echo "✅ Đã import: $employeeCount nhân viên\n\n";
    
    // === LẤY DỮ LIỆU CHẤM CÔNG ===
    echo "📊 Đang đọc dữ liệu chấm công (có thể mất vài phút)...\n";
    $rawLogs = $zk->getAttendance();
    $totalLogs = count($rawLogs);
    echo "📊 Tổng số dòng log thô: " . $totalLogs . "\n\n";
    
    // === GOM NHÓM DỮ LIỆU ===
    echo "🔄 Đang gom nhóm dữ liệu...\n";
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
    
    // === IMPORT CHẤM CÔNG ===
    echo "🔄 Đang import chấm công vào database...\n";
    echo str_repeat("-", 50) . "\n";
    
    $insertCount = 0;
    $skipCount = 0;
    
    foreach ($groupedData as $item) {
        $userId = $item['user_id'];
        $date = $item['date'];
        $checkIn = $item['check_in'];
        $checkOut = $item['check_out'];
        
        // Tìm employee_id từ user_id
        if (!isset($employeeMap[$userId])) {
            $skipCount++;
            continue;
        }
        
        $employeeId = $employeeMap[$userId];
        
        // Kiểm tra trùng lặp
        $checkStmt = $pdo->prepare("SELECT id FROM attendance WHERE employee_id = ? AND date = ?");
        $checkStmt->execute([$employeeId, $date]);
        
        if (!$checkStmt->fetch()) {
            $insertStmt = $pdo->prepare("
                INSERT INTO attendance (employee_id, date, check_in, check_out, status) 
                VALUES (?, ?, ?, ?, 'present')
            ");
            $insertStmt->execute([$employeeId, $date, $checkIn, $checkOut]);
            $insertCount++;
            
            if ($insertCount <= 20) {
                echo "✅ Thêm: NV $userId - $date | $checkIn -> $checkOut\n";
            }
        }
    }
    
    echo "\n" . str_repeat("-", 50) . "\n";
    echo "📊 KẾT QUẢ CUỐI CÙNG:\n";
    echo "   ✅ Nhân viên: $employeeCount\n";
    echo "   ✅ Chấm công: $insertCount bản ghi\n";
    echo "   ⚠️ Bỏ qua: $skipCount bản ghi\n";
    echo "========================================\n";
    
    $zk->disconnect();
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>