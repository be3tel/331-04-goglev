<?php
class Validator {
    // Валидация телефона: +7XXXXXXXXXX, 8XXXXXXXXXX, 7XXXXXXXXXX, международный
public static function validatePhone($phone) {
    // 1. Международные номера: + и 10–15 цифр
    if (preg_match('/^\+\d{10,15}$/', $phone)) {
        return true;
    }
    // 2. Российские форматы: +7XXXXXXXXXX, 8XXXXXXXXXX, 7XXXXXXXXXX, XXXXXXXXXX
    return preg_match('/^(?:\+7|8|7)?\d{10}$/', $phone) === 1;
}
    

    // Валидация пароля: минимум 8 символов, буквы и цифры
    public static function validatePassword($password) {
        return strlen($password) >= 8 && preg_match('/[A-Za-z]/', $password) && preg_match('/[0-9]/', $password);
    }
}