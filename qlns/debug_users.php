<?php
// debug_users.php - Xem cấu trúc dữ liệu user từ máy

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';
$port = 4370;

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        $users = $zk->getUsers();
        
        // Lấy 3 user đầu để xem cấu trúc
        $sample = array_slice($users, 0, 3);
        
        echo "🔍 CẤU TRÚC DỮ LIỆU USER (3 mẫu đầu):\n";
        echo "========================================\n\n";
        
        foreach ($sample as $index => $user) {
            echo "--- User " . ($index + 1) . " ---\n";
            foreach ($user as $key => $value) {
                echo "  $key = $value\n";
            }
            echo "\n";
        }
        
        $zk->disconnect();
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>