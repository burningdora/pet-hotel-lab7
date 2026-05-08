<?php
require_once 'src/Database.php';

if (isset($_GET['id'])) {
    $db = new Database();
    $pdo = $db->getConnection();
    
    $stmt = $pdo->prepare("DELETE FROM pets WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

// Возвращаемся на главную
header('Location: index.php');
exit;