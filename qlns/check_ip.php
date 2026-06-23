<?php
// check_ip.php - Kiểm tra kết nối đến máy chấm công

require_once 'vendor/autoload.php';
use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP máy chấm công của bạn
$port = 4370;

echo "🔍 Đang kiểm tra kết nối đến máy chấm công: $ip:$port...\n\n";

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n";
        echo "📟 Thiết bị: " . $zk->getDeviceName() . "\n";
        echo "🔢 Serial: " . $zk->getSerialNumber() . "\n";
        
        // Lấy số lượng user
        $users = $zk->getUsers();
        echo "👥 Số nhân viên trên máy: " . count($users) . "\n";
        
        // Lấy dữ liệu chấm công hôm nay
        $attendance = $zk->getAttendance();
        $today = date('Y-m-d');
        $today_logs = [];
        
        foreach ($attendance as $log) {
            $date = substr($log['timestamp'], 0, 10);
            if ($date == $today) {
                $today_logs[] = $log;
            }
        }
        
        echo "📊 Số lần chấm công hôm nay: " . count($today_logs) . "\n";
        
        // Hiển thị 5 bản ghi đầu
        if (count($today_logs) > 0) {
            echo "\n📋 5 bản ghi đầu tiên hôm nay:\n";
            $count = 0;
            foreach ($today_logs as $log) {
                if ($count >= 5) break;
                echo "   - User: {$log['user_id']} - Time: {$log['timestamp']}\n";
                $count++;
            }
        }
        
        $zk->disconnect();
    } else {
        echo "❌ Không thể kết nối đến máy chấm công!\n";
        echo "Vui lòng kiểm tra:\n";
        echo "  - IP có đúng không?\n";
        echo "  - Máy chấm công đã bật chưa?\n";
        echo "  - Dây mạng đã cắm chưa?\n";
        echo "  - Có thể ping được không? (ping $ip)\n";
    }
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>