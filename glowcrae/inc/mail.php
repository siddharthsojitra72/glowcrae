<?php
require_once __DIR__ . '/init.php';

function sendAppMail(string $to, string $subject, string $htmlBody): bool {
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=UTF-8';
    $headers[] = 'From: GLOWCARE <no-reply@localhost>';

    $headersStr = implode("\r\n", $headers);

    $sent = @mail($to, $subject, $htmlBody, $headersStr);

    if (!$sent) {
        $logDir = __DIR__ . '/../data';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0777, true);
        }
        $logFile = $logDir . '/mail_log.txt';
        $entry = "=== " . date('c') . " ===\nTo: $to\nSubject: $subject\n\n$htmlBody\n\n";
        @file_put_contents($logFile, $entry, FILE_APPEND);
        return true;
    }

    return true;
}


