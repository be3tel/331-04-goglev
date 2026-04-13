<?php
$xmlFile = __DIR__ . '/../results.xml';

echo "<h1>Диагностика</h1>";
echo "<p>Путь к results.xml: " . realpath($xmlFile) . "</p>";

if (!file_exists($xmlFile)) {
    echo "<p style='color:red'>Файл НЕ НАЙДЕН</p>";
} else {
    echo "<p>Файл найден, размер: " . filesize($xmlFile) . " байт</p>";
    $content = file_get_contents($xmlFile);
    echo "<pre>" . htmlspecialchars(substr($content, 0, 2000)) . "</pre>";
    
    // Попробуем распарсить
    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($content);
    if ($xml === false) {
        echo "<p style='color:red'>Ошибка парсинга XML</p>";
        foreach(libxml_get_errors() as $error) {
            echo "<pre>" . htmlspecialchars($error->message) . "</pre>";
        }
    } else {
        $total = (int)$xml->testsuites['tests'];
        echo "<p>✅ XML распарсен. Всего тестов: $total</p>";
    }
}
?>