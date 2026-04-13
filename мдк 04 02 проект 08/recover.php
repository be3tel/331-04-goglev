<?php
require_once 'config.php';
initDatabase();

$error = '';
$phone = '';
$question = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST['csrf_token'])) {
    $phone = trim($_POST['phone']);
    
    if (validatePhone($phone)) {
        $db = getDB();
        $stmt = $db->prepare("SELECT secret_question FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $_SESSION['recovery_phone'] = $phone;
            redirect('reset-password.php');
        } else {
            $error = "Пользователь с таким номером не найден";
        }
    } else {
        $error = "Неверный формат номера телефона";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Восстановление пароля</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h1>Восстановление пароля</h1>
            
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                
                <div class="input-group">
                    <label for="phone">Введите номер телефона:</label>
                    <input type="text" id="phone" name="phone" 
                           placeholder="+7-XXX-XXX-XX-XX" 
                           value="<?= htmlspecialchars($phone) ?>" required>
                </div>
                
                <button type="submit" class="btn">Продолжить</button>
            </form>
            
            <p class="form-footer">
                <a href="login.php">Вернуться к входу</a>
            </p>
        </div>
    </div>
</body>
</html>