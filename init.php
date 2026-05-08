<?php
require_once 'src/Database.php';

try {
    $db = new Database();
    $pdo = $db->getConnection();

    // Создаем таблицу пользователей
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT, 
        username TEXT NOT NULL UNIQUE, 
        password_hash TEXT NOT NULL, 
        role TEXT DEFAULT 'client'
    )");

    // Создаем таблицу питомцев (ПРОВЕРЬ: тут name, type, breed, price)
    $pdo->exec("CREATE TABLE IF NOT EXISTS pets (
        id INTEGER PRIMARY KEY AUTOINCREMENT, 
        name TEXT NOT NULL, 
        type TEXT NOT NULL, 
        breed TEXT NOT NULL, 
        price REAL NOT NULL
    )");

    echo "\n ✅ БАЗА ДАННЫХ ГОТОВА! \n";

} catch (Exception $e) {
    echo "\n ❌ ОШИБКА: " . $e->getMessage() . "\n";
}