<?php
spl_autoload_register(function ($class) {
    $classPath = str_replace('\\', '/', $class) . '.php';
    $paths = [
        __DIR__ . '/classes/',        // carpeta classes dins biblioteca/
        __DIR__ . '/interfaces/',
        __DIR__ . '/traits/',
        __DIR__ . '/exceptions/',
    ];

    foreach ($paths as $path) {
        $file = $path . basename($classPath);
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
