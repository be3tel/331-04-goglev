<?php
echo "exec() доступна: " . (function_exists('exec') ? 'ДА' : 'НЕТ');
if (function_exists('exec')) {
    exec('dir 2>&1', $out, $code);
    echo "Команда 'dir' вернула код: $code<br>";
    echo "<pre>" . htmlspecialchars(implode("\n", $out)) . "</pre>";
} else {
    echo "Функция exec() отключена. Откройте php.ini и удалите exec из disable_functions.";
}