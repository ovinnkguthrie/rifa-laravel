<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$sourceDirectory = $root . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'Fixtures';
$dataDirectory = $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'data';

if (!is_dir($dataDirectory) && !mkdir($dataDirectory, 0755, true) && !is_dir($dataDirectory)) {
    fwrite(STDERR, "Could not create storage/app/data." . PHP_EOL);
    exit(1);
}

foreach (['participantes.json', 'premios.json'] as $file) {
    $target = $dataDirectory . DIRECTORY_SEPARATOR . $file;

    if (is_file($target)) {
        continue;
    }

    $source = $sourceDirectory . DIRECTORY_SEPARATOR . $file;

    if (!is_file($source) || !copy($source, $target)) {
        fwrite(STDERR, "Could not initialize " . $file . "." . PHP_EOL);
        exit(1);
    }

    fwrite(STDOUT, "Initialized " . $file . "." . PHP_EOL);
}