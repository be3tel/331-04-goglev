<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

$projectRoot = __DIR__ . '/..';
$xmlFile = $projectRoot . '/results.xml';
$results = null;
$error = null;
$output = null;

// Запуск тестов по нажатию кнопки
if (isset($_POST['run_tests'])) {
    // Удаляем старый XML, чтобы начать с чистого листа
    if (file_exists($xmlFile)) {
        unlink($xmlFile);
    }
    $phpunit = $projectRoot . '/vendor/bin/phpunit';
    if (DIRECTORY_SEPARATOR === '\\') {
        $phpunit = $projectRoot . '/vendor/bin/phpunit.bat';
    }
    $command = 'cd ' . escapeshellarg($projectRoot) . ' && ' . escapeshellarg($phpunit) . ' --log-junit ' . escapeshellarg($xmlFile) . ' tests/ 2>&1';
    exec($command, $outputLines, $returnCode);
    $output = implode("\n", $outputLines);
    // Принудительно очищаем кеш файловой системы
    clearstatcache();
}

// Чтение XML-результатов
if (file_exists($xmlFile) && filesize($xmlFile) > 0) {
    $xml = simplexml_load_file($xmlFile);
    if ($xml !== false) {
        $total = (int)$xml['tests'];
        $failures = (int)$xml['failures'];
        $errors = (int)$xml['errors'];
        $skipped = (int)$xml['skipped'];
        $time = (float)$xml['time'];
        $passed = $total - $failures - $errors - $skipped;

        $details = [];
        foreach ($xml->xpath('//testcase') as $test) {
            $status = 'passed';
            $message = '';
            if ($test->failure) {
                $status = 'failure';
                $message = (string)$test->failure;
            } elseif ($test->error) {
                $status = 'error';
                $message = (string)$test->error;
            } elseif ($test->skipped) {
                $status = 'skipped';
                $message = (string)$test->skipped;
            }
            $details[] = [
                'name' => (string)$test['name'],
                'class' => (string)$test['class'],
                'time' => (float)$test['time'],
                'status' => $status,
                'message' => $message
            ];
        }
        $results = compact('total', 'passed', 'failures', 'errors', 'skipped', 'time', 'details');
    } else {
        $error = "Ошибка парсинга XML. Файл повреждён.";
    }
} else {
    if (!isset($_POST['run_tests'])) {
        $error = "Файл результатов не найден. Нажмите «Запустить все тесты».";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Тесты аутентификации</title>
<style>
    body { font-family: Arial; margin: 20px; background: #f0f2f5; }
    .container { max-width: 1200px; margin: auto; background: white; border-radius: 16px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    h1 { color: #16213e; margin-bottom: 10px; }
    .summary { display: flex; gap: 20px; flex-wrap: wrap; margin: 20px 0; }
    .card { background: #f8f9fa; padding: 15px; border-radius: 8px; text-align: center; flex: 1; min-width: 100px; }
    .card h3 { margin: 0; font-size: 28px; }
    .passed { color: #28a745; }
    .failures { color: #dc3545; }
    .errors { color: #fd7e14; }
    .skipped { color: #6c757d; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f2f2f2; }
    tr.passed { background: #d4edda; }
    tr.failure { background: #f8d7da; }
    tr.error { background: #fff3cd; }
    tr.skipped { background: #e2e3e5; }
    pre { background: #f4f4f4; padding: 5px; overflow-x: auto; margin: 0; }
    button { background: #28a745; color: white; border: none; padding: 10px 20px; font-size: 16px; border-radius: 8px; cursor: pointer; margin: 10px 0; }
    button:hover { background: #218838; }
    .error-box { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin: 10px 0; }
    .info { background: #e9ecef; padding: 8px; border-radius: 8px; margin: 10px 0; font-size: 14px; }
    a { color: #e94560; text-decoration: none; }
    a:hover { text-decoration: underline; }
    .last-updated { font-size: 0.9em; color: #555; }
</style>
</head>
<body>
<div class="container">
    <h1>🐘 Результаты автоматических тестов</h1>
    <form method="post">
        <button type="submit" name="run_tests">▶ Запустить все тесты</button>
    </form>

    <?php if ($error): ?>
        <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($output): ?>
        <details class="info">
            <summary>Вывод PHPUnit (нажмите, чтобы раскрыть)</summary>
            <pre><?= htmlspecialchars($output) ?></pre>
        </details>
    <?php endif; ?>

    <?php if ($results): ?>
        <div class="info last-updated">
            📅 Последнее обновление результатов: <?= date("Y-m-d H:i:s", filemtime($xmlFile)) ?>
        </div>

        <div class="summary">
            <div class="card"><h3 class="passed">✅ <?= $results['passed'] ?></h3><p>Пройдено</p></div>
            <div class="card"><h3 class="failures">❌ <?= $results['failures'] ?></h3><p>Неудач</p></div>
            <div class="card"><h3 class="errors">⚠️ <?= $results['errors'] ?></h3><p>Ошибок</p></div>
            <div class="card"><h3 class="skipped">⏭️ <?= $results['skipped'] ?></h3><p>Пропущено</p></div>
            <div class="card"><h3>📊 <?= $results['total'] ?></h3><p>Всего тестов</p></div>
            <div class="card"><h3>⏱️ <?= round($results['time'], 2) ?> с</h3><p>Время выполнения</p></div>
        </div>

        <?php if (!empty($results['details'])): ?>
            <h2>Детали тестов (<?= count($results['details']) ?>)</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr><th>Тест</th><th>Класс</th><th>Статус</th><th>Время (с)</th><th>Сообщение</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($results['details'] as $test): ?>
                        <tr class="<?= $test['status'] ?>">
                            <td><?= htmlspecialchars($test['name']) ?></td>
                            <td><?= htmlspecialchars($test['class']) ?></td>
                            <td><?= $test['status'] ?></td>
                            <td><?= round($test['time'], 3) ?> с</td>
                            <td><pre><?= htmlspecialchars($test['message']) ?></pre></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php elseif (!isset($_POST['run_tests']) && !$error): ?>
        <p>Нажмите кнопку для запуска тестов.</p>
    <?php endif; ?>
    <p style="margin-top: 20px;"><a href="index.php">← На главную</a></p>
</div>
</body>
</html>