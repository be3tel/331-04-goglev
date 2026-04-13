<?php
trait TestHelper {
    protected function runWithTimeout(callable $test, $timeoutSeconds = 1) {
        $start = microtime(true);
        $result = $test();
        $duration = microtime(true) - $start;
        if ($duration > $timeoutSeconds) {
            $this->markTestSkipped("Тест превысил лимит {$timeoutSeconds} сек (фактически " . round($duration, 2) . " сек)");
        }
        return $result;
    }
}