<?php
use PHPUnit\Framework\TestCase;

class ValidationTest extends TestCase
{
    // 1. Валидный телефон с +7
    public function testValidPhoneWithPlus7()
    {
        $this->assertTrue(Validator::validatePhone('+79161234567'));
    }

    // 2. Валидный телефон с 8
    public function testValidPhoneWith8()
    {
        $this->assertTrue(Validator::validatePhone('89161234567'));
    }

    // 3. Валидный телефон без кода страны (10 цифр)
    public function testValidPhoneWithoutPrefix()
    {
        $this->assertTrue(Validator::validatePhone('9161234567'));
    }

    // 4. Невалидный телефон – слишком короткий
    public function testInvalidPhoneTooShort()
    {
        $this->assertFalse(Validator::validatePhone('12345'));
    }

    // 5. Невалидный телефон – содержит буквы
    public function testInvalidPhoneWithLetters()
    {
        $this->assertFalse(Validator::validatePhone('+7abc1234567'));
    }

    // 6. Валидный пароль
    public function testValidPassword()
    {
        $this->assertTrue(Validator::validatePassword('Pass1234'));
    }

    // 7. Невалидный пароль – слишком короткий (<8)
    public function testInvalidPasswordTooShort()
    {
        $this->assertFalse(Validator::validatePassword('Pass12'));
    }

    // 8. Невалидный пароль – только цифры
    public function testInvalidPasswordOnlyDigits()
    {
        $this->assertFalse(Validator::validatePassword('12345678'));
    }

    // 9. Невалидный пароль – только буквы
    public function testInvalidPasswordOnlyLetters()
    {
        $this->assertFalse(Validator::validatePassword('Password'));
    }

    // 10. Граничные значения длины пароля (8 символов – минимум)
    public function testPasswordBoundaryLength()
    {
        $this->assertTrue(Validator::validatePassword('Abc12345')); // 8 символов
        $this->assertFalse(Validator::validatePassword('Abc1234')); // 7 символов
    }
}