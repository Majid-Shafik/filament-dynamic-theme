<?php

namespace MajidShafik\FilamentDynamicTheme\Models;

use Filament\Facades\Filament;
use Filament\Support\Colors\ColorManager;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use MajidShafik\FilamentDynamicTheme\FilamentDynamicThemePlugin;
use MajidShafik\FilamentDynamicTheme\Services\ThemePaletteService;
use Throwable;

class ThemeSetting extends Model
{
    protected $fillable = [
        'user_id',
        'is_active',
        'theme_preset',
        'primary_color',
        'gray_palette',
        'default_theme_mode',
        'font_family',
        'density',
        'button_radius',
        'sidebar_icon_coloring',
        'sidebar_icon_color',
        'sidebar_item_rounded',
        'sidebar_item_radius',
        'updated_by_id',
    ];

    public function getTable(): string
    {
        return (string) config('filament-dynamic-theme.table_name', 'theme_settings');
    }

    /**
     * @return array{
     *     theme_preset: string,
     *     primary_color: string,
     *     gray_palette: string,
     *     default_theme_mode: string,
     *     font_family: string,
     *     density: string,
     *     button_radius: string,
     *     sidebar_icon_coloring: bool,
     *     sidebar_icon_color: ?string,
     *     sidebar_item_rounded: bool,
     *     sidebar_item_radius: string,
     * }
     */
    public static function defaults(): array
    {
        $configured = (array) config('filament-dynamic-theme.defaults', []);

        return [
            'is_active' => false,
            'theme_preset' => (string) ($configured['theme_preset'] ?? ThemePaletteService::SYSTEM_DEFAULT_PRESET),
            'primary_color' => ThemePaletteService::normalizeHex((string) ($configured['primary_color'] ?? ThemePaletteService::DEFAULT_PRIMARY_HEX)),
            'gray_palette' => (string) ($configured['gray_palette'] ?? 'stone'),
            'default_theme_mode' => (string) ($configured['default_theme_mode'] ?? 'system'),
            'font_family' => (string) ($configured['font_family'] ?? 'Cairo'),
            'density' => (string) ($configured['density'] ?? 'comfortable'),
            'button_radius' => (string) ($configured['button_radius'] ?? 'pill'),
            'sidebar_icon_coloring' => (bool) ($configured['sidebar_icon_coloring'] ?? false),
            'sidebar_icon_color' => isset($configured['sidebar_icon_color']) && ThemePaletteService::isValidHex((string) $configured['sidebar_icon_color'])
                ? ThemePaletteService::normalizeHex((string) $configured['sidebar_icon_color'])
                : null,
            'sidebar_item_rounded' => (bool) ($configured['sidebar_item_rounded'] ?? true),
            'sidebar_item_radius' => (string) ($configured['sidebar_item_radius'] ?? 'pill'),
        ];
    }

    /**
     * Safely resolve active theme settings from cache/DB with deterministic defaults.
     *
     * @return array{
     *     theme_preset: string,
     *     primary_color: string,
     *     gray_palette: string,
     *     default_theme_mode: string,
     *     font_family: string,
     *     density: string,
     *     button_radius: string,
     *     sidebar_icon_coloring: bool,
     *     sidebar_icon_color: ?string,
     *     sidebar_item_rounded: bool,
     *     sidebar_item_radius: string,
     * }
     */
    public static function isPerUserEnabled(): bool
    {
        try {
            $panel = Filament::getCurrentPanel();
            if ($panel !== null && $panel->hasPlugin('filament-dynamic-theme')) {
                /** @var FilamentDynamicThemePlugin $plugin */
                $plugin = $panel->getPlugin('filament-dynamic-theme');

                return $plugin->isPerUserEnabled();
            }
        } catch (Throwable) {
            // Fallback to config outside panel requests
        }

        return (bool) config('filament-dynamic-theme.per_user', false);
    }

    public static function activeScopeUserId(): ?int
    {
        if (! self::isPerUserEnabled()) {
            return null;
        }

        $id = Filament::auth()->id();

        return $id !== null ? (int) $id : null;
    }

    public static function cacheKeyFor(?int $userId = null): string
    {
        $base = (string) config('filament-dynamic-theme.cache_key', 'filament_dynamic_theme:settings:v1');

        return $userId !== null ? "{$base}:user:{$userId}" : "{$base}:global";
    }

    public static function resolved(): array
    {
        $defaults = self::defaults();
        $tableName = (string) config('filament-dynamic-theme.table_name', 'theme_settings');
        $userId = self::activeScopeUserId();
        $cacheKey = self::cacheKeyFor($userId);
        $ttl = (int) config('filament-dynamic-theme.cache_ttl', 600);

        try {
            if (! Schema::hasTable($tableName)) {
                return $defaults;
            }

            $cached = Cache::remember($cacheKey, now()->addSeconds($ttl), function () use ($defaults, $userId): array {
                $record = $userId !== null
                    ? (self::query()->where('user_id', $userId)->first() ?? self::query()->whereNull('user_id')->first())
                    : self::query()->whereNull('user_id')->first();

                if (! $record) {
                    return $defaults;
                }

                return [
                    'is_active' => (bool) ($record->is_active ?? true),
                    'theme_preset' => array_key_exists((string) $record->theme_preset, ThemePaletteService::themePresetOptions())
                        ? (string) $record->theme_preset
                        : $defaults['theme_preset'],
                    'primary_color' => ThemePaletteService::normalizeHex($record->primary_color),
                    'gray_palette' => array_key_exists($record->gray_palette, ThemePaletteService::grayPaletteOptions())
                        ? $record->gray_palette
                        : $defaults['gray_palette'],
                    'default_theme_mode' => array_key_exists($record->default_theme_mode, ThemePaletteService::themeModeOptions())
                        ? $record->default_theme_mode
                        : $defaults['default_theme_mode'],
                    'font_family' => array_key_exists($record->font_family, ThemePaletteService::fontOptions())
                        ? $record->font_family
                        : $defaults['font_family'],
                    'density' => array_key_exists($record->density, ThemePaletteService::densityOptions())
                        ? $record->density
                        : $defaults['density'],
                    'button_radius' => array_key_exists((string) $record->button_radius, ThemePaletteService::buttonRadiusOptions())
                        ? (string) $record->button_radius
                        : $defaults['button_radius'],
                    'sidebar_icon_coloring' => (bool) ($record->sidebar_icon_coloring ?? false),
                    'sidebar_icon_color' => ThemePaletteService::isValidHex($record->sidebar_icon_color)
                        ? ThemePaletteService::normalizeHex($record->sidebar_icon_color)
                        : null,
                    'sidebar_item_rounded' => (bool) ($record->sidebar_item_rounded ?? true),
                    'sidebar_item_radius' => array_key_exists((string) $record->sidebar_item_radius, ThemePaletteService::sidebarItemRadiusOptions())
                        ? (string) $record->sidebar_item_radius
                        : $defaults['sidebar_item_radius'],
                ];
            });

            return [...$defaults, ...(is_array($cached) ? $cached : [])];
        } catch (Throwable) {
            return $defaults;
        }
    }

    public static function clearCache(?int $userId = null): void
    {
        Cache::forget(self::cacheKeyFor($userId));
        if ($userId === null) {
            Cache::forget(self::cacheKeyFor(self::activeScopeUserId()));
        }

        if (app()->bound(ColorManager::class)) {
            app()->forgetInstance(ColorManager::class);
            FilamentColor::clearResolvedInstances();
        }
    }
}
