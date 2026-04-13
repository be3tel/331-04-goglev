<?php
class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function register($phone, $password) {
        if (empty($phone) || empty($password)) {
            return ['success' => false, 'error' => 'Телефон и пароль не могут быть пустыми'];
        }
        if (!Validator::validatePhone($phone)) {
            return ['success' => false, 'error' => 'Неверный формат телефона'];
        }
        if (!Validator::validatePassword($password)) {
            return ['success' => false, 'error' => 'Пароль должен содержать минимум 8 символов, буквы и цифры'];
        }
        $stmt = $this->db->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        if ($stmt->fetch()) {
            return ['success' => false, 'error' => 'Телефон уже зарегистрирован'];
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (phone, password_hash) VALUES (?, ?)");
        if ($stmt->execute([$phone, $hash])) {
            // ВАЖНО: приводим к int
            return ['success' => true, 'user_id' => (int)$this->db->lastInsertId()];
        }
        return ['success' => false, 'error' => 'Ошибка БД'];
    }

    public function login($phone, $password) {
        if (empty($phone) || empty($password)) {
            return ['success' => false, 'error' => 'Телефон и пароль не могут быть пустыми'];
        }
        $stmt = $this->db->prepare("SELECT id, password_hash FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user) {
            return ['success' => false, 'error' => 'Пользователь не найден'];
        }
        if (password_verify($password, $user['password_hash'])) {
            // ВАЖНО: приводим к int
            return ['success' => true, 'user_id' => (int)$user['id']];
        }
        return ['success' => false, 'error' => 'Неверный пароль'];
    }
}