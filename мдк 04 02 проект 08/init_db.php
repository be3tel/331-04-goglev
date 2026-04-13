<?php
require_once 'config.php';

// Инициализируем БД
if (initDatabase()) {
    echo '<!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Инициализация БД</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-card">
                <h1>База данных</h1>
                <div class="alert alert-success">
                    <p>База данных успешно инициализирована!</p>
                    <p><strong>Путь:</strong> ' . DB_PATH . '</p>
                    <p><strong>Размер:</strong> ' . (file_exists(DB_PATH) ? round(filesize(DB_PATH) / 1024, 2) . ' KB' : 'Не создана') . '</p>
                </div>
                <div class="auth-links">
                    <p><a href="register.php">Перейти к регистрации</a></p>
                    <p><a href="login.php">Перейти ко входу</a></p>
                    <p><a href="index.php">На главную</a></p>
                </div>
            </div>
        </div>
    </body>
    </html>';
}
?>