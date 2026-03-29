<?php

function summarize_log_levels(string $content): array
{
    $result = [];

    foreach (preg_split('/\R/', trim($content)) as $line) {
        if ($line === '') {
            continue;
        }

        if (preg_match('/\[(INFO|WARN|ERROR)\]/', $line, $matches) !== 1) {
            continue;
        }

        $level = $matches[1];
        $result[$level] = ($result[$level] ?? 0) + 1;
    }

    ksort($result);
    return $result;
}

if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'])) {
    $path = $argv[1] ?? '';
    if ($path === '' || !is_file($path)) {
        fwrite(STDERR, "usage: php src/log_parser.php <log-file>\n");
        exit(1);
    }

    echo json_encode(summarize_log_levels(file_get_contents($path)), JSON_PRETTY_PRINT) . PHP_EOL;
}
