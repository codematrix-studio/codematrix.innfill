<?php

declare(strict_types=1);

require_once __DIR__ . '/../lib/InnValidator.php';

use CodeMatrix\\InnFill\\InnValidator;

$tests = [
    'valid legal entity INN' => ['7707083893', true],
    'valid individual entrepreneur INN' => ['500100732259', true],
    'invalid legal entity checksum' => ['7707083894', false],
    'invalid entrepreneur checksum' => ['500100732250', false],
    'too short' => ['770708389', false],
    'too long' => ['77070838931', false],
    'unsupported length' => ['12345678901', false],
    'non-numeric value' => ['abcdefghij', false],
    'empty value' => ['', false],
];

$failed = 0;
foreach ($tests as $name => [$inn, $expected]) {
    $actual = InnValidator::isValid($inn);
    if ($actual !== $expected) {
        fwrite(STDERR, sprintf("FAIL: %s (expected %s, got %s)\n", $name, var_export($expected, true), var_export($actual, true)));
        $failed++;
        continue;
    }

    fwrite(STDOUT, sprintf("PASS: %s\n", $name));
}

if ($failed > 0) {
    exit(1);
}

fwrite(STDOUT, sprintf("All %d INN validation tests passed.\n", count($tests)));
