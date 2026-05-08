<?php

/**
 * Класс Database для работы с базой данных через PDO.
 * Используем SQLite для надежной работы в облачной среде.
 */
class Database {
    /** @var PDO|null */
    private $pdo = null;

    /**
     * Конструктор: устанавливает соединение с файлом базы данных.
     */
    public function __construct() {
        // Путь к файлу базы данных в корне проекта
        $dbPath = __DIR__ . '/../database.sqlite';
        
        try {
            $this->pdo = new PDO("sqlite:" . $dbPath);
            // Включаем режим исключений для отладки ошибок
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Устанавливаем получение данных в виде ассоциативных массивов
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            // Включаем поддержку связей FOREIGN KEY
            $this->pdo->exec("PRAGMA foreign_keys = ON;");
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }

    /**
     * Возвращает объект подключения.
     * @return PDO
     */
    public function getConnection(): PDO {
        return $this->pdo;
    }
}