<?php
$file = __DIR__ . '/chat.csv';

if (!isset($_POST['index'])) exit("ERR");

$lines = file($file);
unset($lines[$_POST['index'] + 1]); // +1 to skip header row

file_put_contents($file, $lines);
echo "OK";
