<?php
// config.php

// Определяем DB_PATH перед использованием
define('DB_PATH', __DIR__ . '/database/database.db');

// Секретные вопросы
define('SECRET_QUESTIONS', [
    'Как звали вашего первого питомца?',
    'Девичья фамилия вашей матери?',
    'В каком городе вы родились?',
    'Любимая книга в детстве?',
    'Кличка вашего лучшего друга в школе?'
]);

// Подключение к SQLite
function getDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            // Создаем папку database если ее нет
            $db_dir = dirname(DB_PATH);
            if (!is_dir($db_dir)) {
                mkdir($db_dir, 0755, true);
            }
            
            $db = new PDO('sqlite:' . DB_PATH);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $db->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            die('Ошибка подключения к БД: ' . $e->getMessage());
        }
    }
    
    return $db;
}

// Инициализация базы данных
function initDatabase() {
    $db = getDB();
    
    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        phone TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        secret_question TEXT NOT NULL,
        secret_answer TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        last_login DATETIME
    )
    ";
    
    try {
        $db->exec($sql);
        return true;
    } catch (PDOException $e) {
        die('Ошибка создания таблицы: ' . $e->getMessage());
    }
}

// Валидация телефона
function validatePhone($phone) {
    return preg_match('/^\+7-\d{3}-\d{3}-\d{2}-\d{2}$/', $phone);
}

// Валидация пароля
function validatePassword($password) {
    if (strlen($password) < 6 || strlen($password) > 10) {
        return false;
    }
    return preg_match('/^[A-Za-z0-9!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]+$/', $password);
}

// CSRF защита
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || !isset($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Хэширование и проверка секретного ответа
function hashSecretAnswer($answer) {
    return password_hash(strtolower(trim($answer)), PASSWORD_DEFAULT);
}

function verifySecretAnswer($answer, $hash) {
    return password_verify(strtolower(trim($answer)), $hash);
}

// Функция для форматирования даты
function formatDate($date) {
    return date('d.m.Y H:i', strtotime($date));
}

// Функция для вывода сообщений об ошибках/успехе
function displayMessages() {
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
}
?>