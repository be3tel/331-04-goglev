<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../vendor/autoload.php';

// Загружаем конфигурацию тестовой БД
$config = require __DIR__ . '/../config/database.php';
$config['database']['dbname'] = __DIR__ . '/../test_database.sqlite'; // для SQLite

// Создаём свежую тестовую БД на основе структуры основной
$db = new PDO('sqlite:' . $config['database']['dbname']);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Создаём таблицу users (аналог основной)
$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        phone VARCHAR(20) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        reset_code VARCHAR(6),
        reset_expires DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

// Очищаем таблицу перед каждым запуском тестов (чистое состояние)
$db->exec("DELETE FROM users");