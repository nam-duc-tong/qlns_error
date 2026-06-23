<?php
// debug_user_structure.php - Xem chính xác cấu trúc user từ máy

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';  // IP của bạn
$port = 4370;

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        $users = $zk->getUsers();
        
        echo "🔍 CẤU TRÚC DỮ LIỆU USER (3 mẫu đầu):\n";
        echo "========================================\n";
        
        $sample = array_slice($users, 0, 3);
        foreach ($sample as $index => $user) {
            echo "\n--- User " . ($index + 1) . " ---\n";
            foreach ($user as $key => $value) {
                echo "  [$key] => $value\n";
            }
        }
        
        echo "\n📊 Tổng số user: " . count($users) . "\n";
        
        $zk->disconnect();
    } else {
        echo "❌ Không thể kết nối!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>