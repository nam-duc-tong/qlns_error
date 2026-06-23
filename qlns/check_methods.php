<?php
require_once 'vendor/autoload.php';

use MshadyDev\ZKTeco\ZKTeco;

$zk = new ZKTeco('192.168.0.24', 4370);

// Liệt kê tất cả các phương thức có sẵn
$methods = get_class_methods($zk);
echo "<h2>Các phương thức có sẵn trong ZKTeco:</h2>";
echo "<ul>";
foreach ($methods as $method) {
    if (strpos($method, 'get') === 0 || strpos($method, 'set') === 0 || 
        strpos($method, 'connect') === 0 || strpos($method, 'disconnect') === 0) {
        echo "<li>$method</li>";
    }
}
echo "</ul>";
?>