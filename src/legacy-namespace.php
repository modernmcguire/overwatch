<?php

// Before 1.4.1 (and 2.1.0) the namespace was spelled Modernmcguire\Overwatch. Composer's PSR-4
// prefixes are case-sensitive, so code still using that spelling would stop
// autoloading. PHP class names are case-insensitive, so requiring the class file
// is enough to satisfy the old spelling. It has to be a require: PHP won't autoload
// a name that differs only by case from the one it's already autoloading.
spl_autoload_register(function (string $class): void {
    $legacyPrefix = 'Modernmcguire\\Overwatch\\';

    if (strpos($class, $legacyPrefix) !== 0) {
        return;
    }

    $relative = substr($class, strlen($legacyPrefix));
    $factories = 'Database\\Factories\\';

    $file = strpos($relative, $factories) === 0
        ? dirname(__DIR__).'/database/factories/'.substr($relative, strlen($factories))
        : __DIR__.'/'.$relative;

    $file = str_replace('\\', '/', $file).'.php';

    if (is_file($file)) {
        require_once $file;
    }
});
