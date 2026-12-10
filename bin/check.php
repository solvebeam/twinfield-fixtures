<?php

/**
 * Checks the fixtures: soap/ has only well-formed XML files, rest/ only valid JSON files.
 *
 * Usage: php bin/check.php
 */

declare(strict_types=1);

libxml_use_internal_errors(true);

$root = dirname(__DIR__);
$problems = [];
$checked = 0;

foreach (['soap' => 'xml', 'rest' => 'json'] as $directory => $extension) {
    foreach (scandir($root . '/' . $directory) ?: [] as $name) {
        if ($name === '.' || $name === '..') {
            continue;
        }

        $file = $root . '/' . $directory . '/' . $name;
        $checked++;

        if (pathinfo($name, PATHINFO_EXTENSION) !== $extension) {
            $problems[] = sprintf('%s/%s: not a .%s file', $directory, $name, $extension);

            continue;
        }

        $contents = (string) file_get_contents($file);

        if ($extension === 'json') {
            if (!json_validate($contents)) {
                $problems[] = sprintf('%s/%s: invalid JSON, %s', $directory, $name, json_last_error_msg());
            }

            continue;
        }

        if (!(new DOMDocument())->loadXML($contents, LIBXML_PARSEHUGE)) {
            $error = libxml_get_last_error();
            $problems[] = sprintf('%s/%s: invalid XML, %s', $directory, $name, trim($error->message ?? 'unknown error'));
            libxml_clear_errors();
        }
    }
}

foreach ($problems as $problem) {
    echo $problem, PHP_EOL;
}

echo sprintf('%d fixture(s) checked, %d problem(s).', $checked, count($problems)), PHP_EOL;

exit($problems === [] ? 0 : 1);
