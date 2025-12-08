<?php
$file = __DIR__ . '/chat.csv';

if (!file_exists($file)) {
    file_put_contents($file, "\"Time\",\"User\",\"Message\"\n");
}

if (isset($_POST['msg']) && trim($_POST['msg']) !== '') {
    $msg  = trim($_POST['msg']);
    $user = trim($_POST['user'] ?? "Unknown");

    // Sanitize
    $msg  = str_replace(["\n", "\r", '"'], [' ', ' ', '""'], $msg);
    $user = str_replace(['"', "\n", "\r"], ['""', ' ', ' '], $user);

    // New message line
    $line = '"' . date('Y-m-d H:i:s') . '","' . $user . '","' . $msg . '"' . PHP_EOL;

    // Append the new message
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);

    // AUTO-PRUNE: Keep only the header + last 100 messages
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (count($lines) > 101) {  // 1 header + 100 messages
        $lines = array_slice($lines, -100);  // keep newest 100
        // Rebuild file: header + 100 messages
        file_put_contents($file, "\"Time\",\"User\",\"Message\"\n" . implode("\n", $lines) . "\n");
    }

    echo "OK";
    exit;
}
?>
