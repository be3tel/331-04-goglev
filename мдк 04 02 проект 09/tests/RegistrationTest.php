<?php
use PHPUnit\Framework\TestCase;

class RegistrationTest extends TestCase
{
    private $user;
    private $db;

    protected function setUp(): void
    {
        $this->user = new User();
        $this->db = Database::getInstance()->getConnection();
        $this->db->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->db->rollBack();
    }

    // 1. Успешная регистрация
    public function testSuccessfulRegistration()
    {
        $result = $this->user->register('+79161234567', 'ValidPass123');
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('user_id', $result);
    }

    // 2. Регистрация с уже существующим телефоном
    public function testRegistrationDuplicatePhone()
    {
        $this->user->register('+79161111111', 'Pass1234');
        $result = $this->user->register('+79161111111', 'OtherPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Телефон уже зарегистрирован', $result['error']);
    }

    // 3. Невалидный телефон
    public function testRegistrationInvalidPhone()
    {
        $result = $this->user->register('123', 'ValidPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Неверный формат телефона', $result['error']);
    }

    // 4. Слабый пароль
    public function testRegistrationWeakPassword()
    {
        $result = $this->user->register('+79161234567', 'weak');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Пароль должен содержать', $result['error']);
    }

    // 5. Проверка хеширования пароля
    public function testPasswordIsHashed()
    {
        $this->user->register('+79169999999', 'Secret123');
        $stmt = $this->db->prepare("SELECT password_hash FROM users WHERE phone = '+79169999999'");
        $stmt->execute();
        $hash = $stmt->fetchColumn();
        $this->assertNotEquals('Secret123', $hash);
        $this->assertTrue(password_verify('Secret123', $hash));
    }

    // 6. Регистрация с международным номером (+375)
    public function testInternationalPhone()
    {
        $result = $this->user->register('+375291234567', 'MinskPass123');
        $this->assertTrue($result['success']);
    }

    // 7. Регистрация с телефоном, начинающимся с 7 (без +)
    public function testPhoneStartingWith7()
    {
        $result = $this->user->register('79161234567', 'Pass1234');
        $this->assertTrue($result['success']);
    }

    // 8. Пустой телефон
    public function testEmptyPhone()
    {
        $result = $this->user->register('', 'Pass1234');
        $this->assertFalse($result['success']);
    }

    // 9. Пустой пароль
    public function testEmptyPassword()
    {
        $result = $this->user->register('+79161234567', '');
        $this->assertFalse($result['success']);
    }

    // 10. Очень длинный телефон (более 20 символов)
    public function testVeryLongPhone()
    {
        $longPhone = '+7' . str_repeat('1', 20);
        $result = $this->user->register($longPhone, 'Pass1234');
        $this->assertFalse($result['success']);
    }

    // 11. Очень длинный пароль (100 символов)
    public function testVeryLongPassword()
    {
        $longPass = str_repeat('a', 90) . '123';
        $result = $this->user->register('+79161234567', $longPass);
        $this->assertTrue($result['success']); // ограничений на длину нет
    }

    // 12. Спецсимволы в пароле
    public function testSpecialCharsInPassword()
    {
        $result = $this->user->register('+79161234567', 'Pass!@#123');
        $this->assertTrue($result['success']);
    }

    // 13. Телефон с пробелами
    public function testPhoneWithSpaces()
    {
        $result = $this->user->register('+7 916 123 45 67', 'Pass1234');
        $this->assertFalse($result['success']);
    }

    // 14. Телефон с дефисами
    public function testPhoneWithDashes()
    {
        $result = $this->user->register('+7-916-123-45-67', 'Pass1234');
        $this->assertFalse($result['success']);
    }

    // 15. Пароль только из цифр (невалидный)
    public function testPasswordOnlyDigits()
    {
        $result = $this->user->register('+79161234567', '12345678');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('буквы', $result['error']);
    }
}