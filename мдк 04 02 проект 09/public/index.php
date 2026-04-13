<?php
session_start();

// Ручное подключение классов (если Composer не используется)
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Validator.php';
require_once __DIR__ . '/../classes/PasswordReset.php';

// Инициализация БД и создание таблицы, если её нет
$db = Database::getInstance()->getConnection();

$userManager = new User();
$passwordReset = new PasswordReset();

$action = $_GET['action'] ?? 'home';
$message = '';
$messageType = '';

// Обработка POST-запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];
        $result = $userManager->register($phone, $password);
        if ($result['success']) {
            $message = 'Регистрация прошла успешно! Теперь вы можете войти.';
            $messageType = 'success';
        } else {
            $message = $result['error'];
            $messageType = 'error';
        }
    }
    elseif (isset($_POST['login'])) {
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];
        $result = $userManager->login($phone, $password);
        if ($result['success']) {
            $_SESSION['user_id'] = $result['user_id'];
            $_SESSION['phone'] = $phone;
            $message = 'Добро пожаловать!';
            $messageType = 'success';
            header('Location: index.php?action=home');
            exit;
        } else {
            $message = $result['error'];
            $messageType = 'error';
        }
    }
    elseif (isset($_POST['reset_request'])) {
        $phone = trim($_POST['phone']);
        $result = $passwordReset->requestReset($phone);
        if ($result['success']) {
            $_SESSION['reset_phone'] = $phone;
            $_SESSION['reset_code'] = $result['code'];
            $message = "Код восстановления: {$result['code']} (в реальном проекте придёт по SMS)";
            $messageType = 'info';
            header('Location: index.php?action=reset_confirm');
            exit;
        } else {
            $message = $result['error'];
            $messageType = 'error';
        }
    }
    elseif (isset($_POST['reset_confirm'])) {
        $phone = $_SESSION['reset_phone'] ?? '';
        $code = $_POST['code'];
        $newPassword = $_POST['new_password'];
        $result = $passwordReset->resetPassword($phone, $code, $newPassword);
        if ($result['success']) {
            $message = 'Пароль успешно изменён! Теперь войдите с новым паролем.';
            $messageType = 'success';
            unset($_SESSION['reset_phone'], $_SESSION['reset_code']);
            header('Location: index.php?action=login');
            exit;
        } else {
            $message = $result['error'];
            $messageType = 'error';
        }
    }
    elseif (isset($_POST['logout'])) {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}

// Определяем, какую страницу показывать
$form = $_GET['action'] ?? 'home';
if (isset($_SESSION['user_id']) && $form === 'home') {
    $form = 'profile';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система аутентификации</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        header {
            background: #16213e;
            color: white;
            padding: 1.5rem;
        }
        header h1 { margin-bottom: 0.5rem; font-size: 1.8rem; }
        nav {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 1rem;
        }
        nav a, .nav-logout {
            background: #0f3460;
            color: white;
            padding: 0.5rem 1rem;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        nav a:hover, .nav-logout:hover { background: #e94560; }
        .nav-logout { background: #c41e3a; }
        main { padding: 2rem; }
        h2 {
            color: #16213e;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #e94560;
            display: inline-block;
            padding-bottom: 0.3rem;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-width: 400px;
            margin-top: 1rem;
        }
        label { font-weight: 600; }
        input {
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        input:focus {
            outline: none;
            border-color: #e94560;
            box-shadow: 0 0 0 2px rgba(233,69,96,0.2);
        }
        button {
            background: #e94560;
            color: white;
            border: none;
            padding: 0.8rem;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background: #c41e3a; }
        small { color: #666; font-size: 0.85rem; margin-top: -0.5rem; display: block; }
        .message {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 2rem;
        }
        .success { background: #d4edda; color: #155724; border-left: 5px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; }
        .info { background: #d1ecf1; color: #0c5460; border-left: 5px solid #17a2b8; }
        footer {
            background: #f8f9fa;
            text-align: center;
            padding: 1rem;
            color: #666;
            font-size: 0.9rem;
        }
        a { color: #e94560; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>🔐 Система аутентификации</h1>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="?action=home">Главная</a>
                <a href="?action=profile">Мой профиль</a>
                <a href="test_results.php" target="_blank">Тесты</a>
                <form method="post" style="display: inline;">
                    <button type="submit" name="logout" class="nav-logout">Выйти</button>
                </form>
            <?php else: ?>
                <a href="?action=login">Вход</a>
                <a href="?action=register">Регистрация</a>
                <a href="?action=reset_request">Забыли пароль?</a>
                <a href="test_results.php" target="_blank">Тесты</a>
            <?php endif; ?>
        </nav>
    </header>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <main>
        <?php if ($form === 'profile'): ?>
            <h2>👋 Привет, <?= htmlspecialchars($_SESSION['phone']) ?>!</h2>
            <p>Вы успешно вошли в систему. Здесь может быть ваш личный кабинет.</p>
            <p><a href="../web/test_results.php" target="_blank">Запустить тесты</a></p>

        <?php elseif ($form === 'register'): ?>
            <h2>Регистрация</h2>
            <form method="post">
                <label>Телефон:</label>
                <input type="tel" name="phone" placeholder="+79161234567" required>
                <small>Форматы: +79161234567, 89161234567, 9161234567</small>
                <label>Пароль:</label>
                <input type="password" name="password" required>
                <small>Минимум 8 символов, буквы и цифры</small>
                <button type="submit" name="register">Зарегистрироваться</button>
            </form>

        <?php elseif ($form === 'login'): ?>
            <h2>Вход</h2>
            <form method="post">
                <label>Телефон:</label>
                <input type="tel" name="phone" placeholder="+79161234567" required>
                <label>Пароль:</label>
                <input type="password" name="password" required>
                <button type="submit" name="login">Войти</button>
            </form>

        <?php elseif ($form === 'reset_request'): ?>
            <h2>Восстановление пароля</h2>
            <form method="post">
                <label>Телефон:</label>
                <input type="tel" name="phone" placeholder="+79161234567" required>
                <button type="submit" name="reset_request">Получить код</button>
            </form>

        <?php elseif ($form === 'reset_confirm'): ?>
            <h2>Введите код и новый пароль</h2>
            <form method="post">
                <label>Код из SMS:</label>
                <input type="text" name="code" placeholder="123456" required>
                <label>Новый пароль:</label>
                <input type="password" name="new_password" required>
                <small>Минимум 8 символов, буквы и цифры</small>
                <button type="submit" name="reset_confirm">Сбросить пароль</button>
            </form>

        <?php else: ?>
            <h2>Добро пожаловать!</h2>
            <p>Это система аутентификации с автоматическим тестированием.</p>
            <p>Используйте меню для входа, регистрации или восстановления пароля.</p>
            <p>🔍 <a href="../web/test_results.php" target="_blank">Перейти к результатам тестов</a></p>
        <?php endif; ?>
    </main>

    <footer>
        <p>МДК 04.02 – Проект 09 | Система автоматического тестирования</p>
    </footer>
</div>
</body>
</html>