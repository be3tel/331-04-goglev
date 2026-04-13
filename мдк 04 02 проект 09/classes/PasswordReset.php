<?php
class PasswordReset {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Генерация 6-значного кода
    private function generateCode() {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    // Запрос кода восстановления
    public function requestReset($phone) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        if (!$stmt->fetch()) {
            return ['success' => false, 'error' => 'Телефон не найден'];
        }
        $code = $this->generateCode();
        $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));
        $stmt = $this->db->prepare("UPDATE users SET reset_code = ?, reset_expires = ? WHERE phone = ?");
        if ($stmt->execute([$code, $expires, $phone])) {
            // В реальности здесь отправка SMS, для тестов просто возвращаем код
            return ['success' => true, 'code' => $code];
        }
        return ['success' => false, 'error' => 'Ошибка БД'];
    }

    // Сброс пароля по коду
    public function resetPassword($phone, $code, $newPassword) {
        if (!Validator::validatePassword($newPassword)) {
    return ['success' => false, 'error' => 'Пароль должен содержать минимум 8 символов, буквы и цифры'];
}
        $stmt = $this->db->prepare("SELECT reset_code, reset_expires FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || $user['reset_code'] !== $code) {
            return ['success' => false, 'error' => 'Неверный код'];
        }
        if (strtotime($user['reset_expires']) < time()) {
            return ['success' => false, 'error' => 'Код истёк'];
        }
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password_hash = ?, reset_code = NULL, reset_expires = NULL WHERE phone = ?");
        if ($stmt->execute([$hash, $phone])) {
            return ['success' => true];
        }
        return ['success' => false, 'error' => 'Ошибка БД'];
    }
}