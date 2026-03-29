<?php

require __DIR__ . '/../src/log_parser.php';

$result = summarize_log_levels("[INFO] started\n[ERROR] failed\n[INFO] retried\n");

if (($result['INFO'] ?? 0) !== 2) {
    fwrite(STDERR, "INFO count mismatch\n");
    exit(1);
}

if (($result['ERROR'] ?? 0) !== 1) {
    fwrite(STDERR, "ERROR count mismatch\n");
    exit(1);
}

echo "OK\n";
