<?php
header("Content-Type: text/plain");

// Correct absolute path (never rely on relative)
$csv = __DIR__ . "/chat.csv";

if (!file_exists($csv)) {
    echo "time,user,msg\n";
    exit;
}

// Output file contents exactly as-is
readfile($csv);
