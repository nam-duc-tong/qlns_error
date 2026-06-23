<?php
// debug_attendance.php - Xem cấu trúc dữ liệu từ máy chấm công

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP của bạn
$port = 4370;

echo "========================================\n";
echo "🔍 DEBUG DỮ LIỆU TỪ MÁY CHẤM CÔNG\n";
echo "========================================\n\n";

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        // Lấy 5 bản ghi đầu tiên để xem cấu trúc
        $attendance = $zk->getAttendance();
        $firstRecords = array_slice($attendance, 0, 5);
        
        echo "📊 Hiển thị 5 bản ghi đầu tiên:\n";
        echo "========================================\n";
        
        foreach ($firstRecords as $index => $record) {
            echo "\n--- Bản ghi " . ($index + 1) . " ---\n";
            foreach ($record as $key => $value) {
                $type = gettype($value);
                if ($value instanceof DateTime) {
                    $value = $value->format('Y-m-d H:i:s');
                }
                echo "  $key ($type) = $value\n";
            }
        }
        
        echo "\n========================================\n";
        echo "📊 Tổng số bản ghi: " . count($attendance) . "\n";
        
        $zk->disconnect();
        
    } else {
        echo "❌ Không thể kết nối!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>