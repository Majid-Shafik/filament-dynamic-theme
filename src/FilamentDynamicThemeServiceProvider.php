<?php

namespace MajidShafik\FilamentDynamicTheme;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentDynamicThemeServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-dynamic-theme';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasTranslations()
            ->hasMigrations([
                'create_theme_settings_table',
                'add_is_active_to_theme_settings_table',
            ]);
    }
}
