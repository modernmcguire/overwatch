<?php

namespace ModernMcGuire\Overwatch;

use ModernMcGuire\Overwatch\Commands\OverwatchGenerate;
use ModernMcGuire\Overwatch\Commands\OverwatchMetrics;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class OverwatchServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package
            ->name('overwatch')
            ->hasConfigFile()
            ->hasRoute('api')
            ->hasCommands([
                OverwatchGenerate::class,
                OverwatchMetrics::class,
            ]);
    }
}
