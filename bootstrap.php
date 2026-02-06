<?php

spl_autoload_register(function (string $class): void {
    $basePath = __DIR__ . '/src/';
    $file = $basePath . str_replace('\\', '/', $class) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
