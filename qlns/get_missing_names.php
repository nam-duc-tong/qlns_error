<?php
// get_missing_names.php - Lấy tên của các mã còn thiếu

require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$ip = '192.168.0.24';
$port = 4370;

$missingCodes = [
    '118', '4', '7', '111', '34', '107', '27', '112', '21', '40',
    '113', '102', '121', '120', '23', '131', '132', '141', '96', '97',
    '164', '147', '140', '98', '175', '176', '177', '9', '210', '211',
    '12', '19', '20', '32', '44', '47', '48', '49', '50'
];

try {
    $zk = new ZKTeco($ip, $port, 60, 0);
    
    if ($zk->connect()) {
        echo "✅ Kết nối thành công!\n\n";
        
        $users = $zk->getUsers();
        
        echo "📋 TÌM TÊN CHO CÁC MÃ CÒN THIẾU:\n";
        echo "========================================\n";
        
        foreach ($users as $user) {
            $userId = $user['user_id'];
            if (in_array($userId, $missingCodes)) {
                echo "Mã: $userId - Tên: " . $user['name'] . "\n";
            }
        }
        
        $zk->disconnect();
    }
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage() . "\n";
}
?>