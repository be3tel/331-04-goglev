<?php
$phpunit = __DIR__ . '/../vendor/bin/phpunit';
if (DIRECTORY_SEPARATOR === '\\') {
    $phpunit = __DIR__ . '/../vendor/bin/phpunit.bat';
}
$xmlFile = __DIR__ . '/../results.xml';
$command = $phpunit . ' --log-junit ' . escapeshellarg($xmlFile) . ' 2>&1';
exec($command, $output, $returnCode);
echo "<pre>";
echo "Команда: $command\n";
echo "Код возврата: $returnCode\n";
echo "Вывод:\n" . htmlspecialchars(implode("\n", $output));
echo "</pre>";
?>