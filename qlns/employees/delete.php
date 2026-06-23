<?php
require_once '../config/database.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php?msg=deleted');
} catch(PDOException $e) {
    header('Location: index.php?error=' . $e->getMessage());
}
?>