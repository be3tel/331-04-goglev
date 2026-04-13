<?php
require_once 'config.php';
initDatabase();

$errors = [];
$success = false;

if (!isset($_SESSION['recovery_phone'])) {
    redirect('recover.php');
}

$phone = $_SESSION['recovery_phone'];
$db = getDB();
$stmt = $db->prepare("SELECT secret_question, secret_answer FROM users WHERE phone = ?");
$stmt->execute([$phone]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    unset($_SESSION['recovery_phone']);
    redirect('recover.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST['csrf_token'])) {
    $secret_answer = trim($_POST['secret_answer']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Проверка ответа
    if (!verifySecretAnswer($secret_answer, $user['secret_answer'])) {
        $errors[] = "Неверный ответ на секретный вопрос";
    }
    
    // Валидация пароля
    if (!validatePassword($new_password)) {
        $errors[] = "Пароль: 6-10 символов, только английские буквы, цифры и символы";
    }
    
    if ($new_password !== $confirm_password) {
        $errors[] = "Пароли не совпадают";
    }
    
    // Смена пароля
    if (empty($errors)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE phone = ?");
        
        if ($stmt->execute([$hashed_password, $phone])) {
            $success = true;
            unset($_SESSION['recovery_phone']);
        } else {
            $errors[] = "Ошибка при смене пароля";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сброс пароля</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h1>Сброс пароля</h1>
            
            <?php if ($success): ?>
                <div class="success">Пароль успешно изменен! <a href="login.php">Войти</a></div>
            <?php else: ?>
                <div class="info">
                    <p><strong>Секретный вопрос:</strong></p>
                    <p><?= htmlspecialchars($user['secret_question']) ?></p>
                </div>
                
                <?php if (!empty($errors)): ?>
                    <div class="error">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    
                    <div class="input-group">
                        <label for="secret_answer">Ответ на вопрос:</label>
                        <input type="text" id="secret_answer" name="secret_answer" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="new_password">Новый пароль:</label>
                        <input type="password" id="new_password" name="new_password" required>
                        <small>6-10 символов, английские буквы, цифры, символы</small>
                    </div>
                    
                    <div class="input-group">
                        <label for="confirm_password">Подтвердите пароль:</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" class="btn">Сменить пароль</button>
                </form>
                
                <p class="form-footer">
                    <a href="recover.php">Вернуться</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>