<?php
use PHPUnit\Framework\TestCase;

class PasswordResetTest extends TestCase
{
    private $reset;
    private $user;
    private $db;

    protected function setUp(): void
    {
        $this->reset = new PasswordReset();
        $this->user = new User();
        $this->db = Database::getInstance()->getConnection();
        $this->db->beginTransaction();
        $this->user->register('+79165555555', 'OldPass123');
    }

    protected function tearDown(): void
    {
        $this->db->rollBack();
    }

    // 1. Запрос кода для существующего пользователя
    public function testRequestResetForExistingUser()
    {
        $result = $this->reset->requestReset('+79165555555');
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('code', $result);
        $this->assertEquals(6, strlen($result['code']));
    }

    // 2. Запрос кода для несуществующего пользователя
    public function testRequestResetForNonExistingUser()
    {
        $result = $this->reset->requestReset('+79161111111');
        $this->assertFalse($result['success']);
        $this->assertEquals('Телефон не найден', $result['error']);
    }

    // 3. Успешный сброс пароля с правильным кодом
    public function testResetPasswordWithValidCode()
    {
        $req = $this->reset->requestReset('+79165555555');
        $code = $req['code'];
        $result = $this->reset->resetPassword('+79165555555', $code, 'NewValid123');
        $this->assertTrue($result['success']);
        // проверяем, что новый пароль работает
        $login = $this->user->login('+79165555555', 'NewValid123');
        $this->assertTrue($login['success']);
    }

    // 4. Сброс с неверным кодом
    public function testResetWithWrongCode()
    {
        $result = $this->reset->resetPassword('+79165555555', '000000', 'NewPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Неверный код', $result['error']);
    }

    // 5. Сброс с истекшим кодом
    public function testResetWithExpiredCode()
    {
        $this->db->prepare("UPDATE users SET reset_code = '123456', reset_expires = datetime('now', '-1 minute') WHERE phone = '+79165555555'")->execute();
        $result = $this->reset->resetPassword('+79165555555', '123456', 'NewPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Код истёк', $result['error']);
    }

    // 6. Слишком слабый новый пароль
    public function testResetWithWeakNewPassword()
    {
        $req = $this->reset->requestReset('+79165555555');
        $code = $req['code'];
        $result = $this->reset->resetPassword('+79165555555', $code, 'weak');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Пароль должен содержать', $result['error']);
    }

    // 7. Сброс на тот же пароль (технически разрешён)
    public function testResetWithSameAsOldPassword()
    {
        $req = $this->reset->requestReset('+79165555555');
        $code = $req['code'];
        $result = $this->reset->resetPassword('+79165555555', $code, 'OldPass123');
        $this->assertTrue($result['success']);
    }

    // 8. Повторный запрос кода – старый код должен замениться
    public function testMultipleResetRequests()
    {
        $req1 = $this->reset->requestReset('+79165555555');
        $code1 = $req1['code'];
        $req2 = $this->reset->requestReset('+79165555555');
        $code2 = $req2['code'];
        $this->assertNotEquals($code1, $code2);
    }

    // 9. Сброс после того, как пароль уже был сброшен (код становится недействительным)
    public function testResetAfterAlreadyReset()
    {
        $req = $this->reset->requestReset('+79165555555');
        $code = $req['code'];
        $this->reset->resetPassword('+79165555555', $code, 'NewPass1');
        $result = $this->reset->resetPassword('+79165555555', $code, 'NewPass2');
        $this->assertFalse($result['success']);
        $this->assertEquals('Неверный код', $result['error']);
    }

    // 10. Сброс с невалидным форматом телефона
    public function testResetWithInvalidPhoneFormat()
    {
        $result = $this->reset->resetPassword('invalid', '123456', 'NewPass123');
        $this->assertFalse($result['success']);
    }

    // 11. Уникальность генерируемых кодов (вероятностная проверка)
    public function testResetCodeGenerationUniqueness()
    {
        $codes = [];
        for ($i = 0; $i < 50; $i++) {
            $req = $this->reset->requestReset('+79165555555');
            $codes[] = $req['code'];
            // очищаем код, чтобы можно было запросить снова
            $this->db->prepare("UPDATE users SET reset_code = NULL WHERE phone = '+79165555555'")->execute();
        }
        $unique = count(array_unique($codes));
        $this->assertGreaterThan(40, $unique);
    }

    // 12. Время жизни кода – 15 минут (проверка через модификацию БД)
    public function testResetCodeExpirationTime()
    {
        $req = $this->reset->requestReset('+79165555555');
        $code = $req['code'];
        // искусственно делаем код просроченным на 16 минут
        $this->db->prepare("UPDATE users SET reset_expires = datetime('now', '-16 minute') WHERE phone = '+79165555555'")->execute();
        $result = $this->reset->resetPassword('+79165555555', $code, 'NewPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Код истёк', $result['error']);
    }

    // 13. Сброс с пустым кодом
    public function testResetWithEmptyCode()
    {
        $result = $this->reset->resetPassword('+79165555555', '', 'NewPass123');
        $this->assertFalse($result['success']);
    }

    // 14. Сброс с null в коде
    public function testResetWithNullCode()
    {
        $result = $this->reset->resetPassword('+79165555555', null, 'NewPass123');
        $this->assertFalse($result['success']);
    }

    // 15. Сброс пароля без предварительного запроса кода
    public function testResetWithoutRequest()
    {
        $result = $this->reset->resetPassword('+79165555555', '000000', 'NewPass123');
        $this->assertFalse($result['success']);
        $this->assertEquals('Неверный код', $result['error']);
    }
}