<?php
require_once 'config.php';
initDatabase();

// Если уже авторизован - на главную
if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$errors = [];
$old_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrf_token)) {
        $errors[] = 'Ошибка безопасности. Обновите страницу.';
    } else {
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $secret_question = $_POST['secret_question'] ?? '';
        $secret_answer = trim($_POST['secret_answer'] ?? '');
        
        $old_data = compact('phone', 'secret_question', 'secret_answer');
        
        // Валидация
        if (!validatePhone($phone)) {
            $errors[] = 'Неверный формат телефона. Используйте: +7-XXX-XXX-XX-XX';
        }
        
        if (!validatePassword($password)) {
            $errors[] = 'Пароль: 6-10 символов, английские буквы, цифры, символы';
        }
        
        if ($password !== $confirm_password) {
            $errors[] = 'Пароли не совпадают';
        }
        
        if (empty($secret_question)) {
            $errors[] = 'Выберите секретный вопрос';
        }
        
        if (empty($secret_answer)) {
            $errors[] = 'Введите ответ на секретный вопрос';
        }
        
        // Проверка уникальности телефона
        if (empty($errors)) {
            $db = getDB();
            $stmt = $db->prepare("SELECT id FROM users WHERE phone = ?");
            $stmt->execute([$phone]);
            
            if ($stmt->fetch()) {
                $errors[] = 'Этот номер телефона уже зарегистрирован';
            }
        }
        
        // Регистрация
        if (empty($errors)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $hashed_answer = hashSecretAnswer($secret_answer);
            
            $stmt = $db->prepare("
                INSERT INTO users (phone, password, secret_question, secret_answer) 
                VALUES (?, ?, ?, ?)
            ");
            
            if ($stmt->execute([$phone, $hashed_password, $secret_question, $hashed_answer])) {
                $_SESSION['success'] = 'Регистрация успешна! Теперь войдите в систему.';
                redirect('login.php');
            } else {
                $errors[] = 'Ошибка регистрации. Попробуйте еще раз.';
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
    <title>Регистрация</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Регистрация</h1>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                
                <div class="form-group">
                    <label for="phone">Номер телефона</label>
                    <input type="text" id="phone" name="phone" 
                           placeholder="+7-999-123-45-67"
                           value="<?= htmlspecialchars($old_data['phone'] ?? '') ?>"
                           required
                           pattern="\+7-\d{3}-\d{3}-\d{2}-\d{2}">
                    <small>Формат: +7-XXX-XXX-XX-XX</small>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input type="password" id="password" name="password" 
                           required
                           minlength="6"
                           maxlength="10">
                    <small>6-10 символов, английские буквы, цифры, символы</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           required
                           minlength="6"
                           maxlength="10">
                </div>
                
                <div class="form-group">
                    <label for="secret_question">Секретный вопрос</label>
                    <select id="secret_question" name="secret_question" required>
                        <option value="">Выберите вопрос</option>
                        <?php foreach (SECRET_QUESTIONS as $question): ?>
                            <option value="<?= htmlspecialchars($question) ?>"
                                <?= (isset($old_data['secret_question']) && $old_data['secret_question'] === $question) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($question) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="secret_answer">Ответ на вопрос</label>
                    <input type="text" id="secret_answer" name="secret_answer"
                           value="<?= htmlspecialchars($old_data['secret_answer'] ?? '') ?>"
                           required>
                    <small>Запомните ответ! Он нужен для восстановления пароля</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
            </form>
            
            <div class="auth-links">
                <p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
                <p><a href="index.php">На главную</a></p>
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
        
        // Валидация пароля
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            
            if (password !== confirm) {
                e.preventDefault();
                alert('Пароли не совпадают!');
                return false;
            }
            
            if (password.length < 6 || password.length > 10) {
                e.preventDefault();
                alert('Пароль должен содержать 6-10 символов');
                return false;
            }
            
            return true;
        });
    </script>
</body>
</html>