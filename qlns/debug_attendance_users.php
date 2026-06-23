<?php
// debug_attendance_users.php - Xem mã nhân viên trong dữ liệu chấm công

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';
$port = 4370;

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        // Lấy 20 bản ghi chấm công đầu tiên
        $attendance = $zk->getAttendance();
        $sample = array_slice($attendance, 0, 20);
        
        echo "📋 DANH SÁCH MÃ NV TRONG DỮ LIỆU CHẤM CÔNG (20 mẫu đầu):\n";
        echo "========================================\n";
        
        $userIds = [];
        foreach ($sample as $record) {
            $userId = $record['user_id'];
            $timestamp = $record['timestamp'];
            $userIds[] = $userId;
            echo "user_id: '$userId' - Thời gian: $timestamp\n";
        }
        
        echo "\n📊 Các mã user_id duy nhất: " . implode(', ', array_unique($userIds)) . "\n";
        
        $zk->disconnect();
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>