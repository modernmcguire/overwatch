<?php

use ModernMcGuire\Overwatch\Metrics\Metric;

it('still autoloads classes referenced with the pre-1.4.1 Modernmcguire casing', function () {
    // A fresh process, so nothing is loaded under the current spelling yet.
    $script = 'require '.var_export(dirname(__DIR__).'/vendor/autoload.php', true).';'
        .'echo get_parent_class(Modernmcguire\Overwatch\Metrics\PhpVersion::class) ?: "missing";';

    $output = shell_exec(escapeshellarg(PHP_BINARY).' -r '.escapeshellarg($script).' 2>&1');

    expect(trim((string) $output))->toBe(Metric::class);
});

it('lets old-casing metrics extend the current base class', function () {
    expect(is_subclass_of('Modernmcguire\Overwatch\Metrics\PhpVersion', Metric::class))->toBeTrue();
});
