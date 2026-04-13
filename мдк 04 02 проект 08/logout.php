<?php
require_once 'config.php';

// Уничтожаем сессию
session_destroy();

// Редирект на страницу входа
redirect('login.php');
?>