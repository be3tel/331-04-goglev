<?php
require_once 'config.php';
initDatabase();

// Если уже авторизован - на главную
if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$errors = [];
$old_phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Ошибка безопасности. Обновите страницу.';
    } else {
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $old_phone = $phone;
        
        if (empty($phone) || empty($password)) {
            $errors[] = 'Заполните все поля';
        } elseif (!validatePhone($phone)) {
            $errors[] = 'Неверный формат телефона. Используйте: +7-XXX-XXX-XX-XX';
        } else {
            $db = getDB();
            $stmt = $db->prepare("SELECT id, phone, password FROM users WHERE phone = ?");
            $stmt->execute([$phone]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_phone'] = $user['phone'];
                
                // Обновляем время последнего входа
                $update = $db->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
                $update->execute([$user['id']]);
                
                $_SESSION['success'] = 'Вы успешно вошли!';
                redirect('index.php');
            } else {
                $errors[] = 'Неверный телефон или пароль';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в систему</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Вход в систему</h1>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                
                <div class="form-group">
                    <label for="phone">Номер телефона</label>
                    <input type="text" id="phone" name="phone" 
                           placeholder="+7-999-123-45-67"
                           value="<?= htmlspecialchars($old_phone) ?>"
                           required
                           pattern="\+7-\d{3}-\d{3}-\d{2}-\d{2}">
                    <small>Формат: +7-XXX-XXX-XX-XX</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Войти</button>
            </form>
            
            <div class="auth-links">
                <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
                <p>Забыли пароль? <a href="recover.php">Восстановить доступ</a></p>
                <p><a href="init-db.php">Инициализировать БД</a></p>
            </div>
        </div>
    </div>
    
    <script src="js/scripts.js"></script>
    <script>
        // Маска для телефона
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('7')) {
                value = '+7-' + value.substring(1);
            } else if (value.startsWith('8')) {
                value = '+7-' + value.substring(1);
            }
            
            // Форматирование
            if (value.length > 4) value = value.substring(0, 4) + '-' + value.substring(4);
            if (value.length > 8) value = value.substring(0, 8) + '-' + value.substring(8);
            if (value.length > 11) value = value.substring(0, 11) + '-' + value.substring(11);
            if (value.length > 14) value = value.substring(0, 14);
            
            e.target.value = value;
        });
    </script>
</body>
</html>