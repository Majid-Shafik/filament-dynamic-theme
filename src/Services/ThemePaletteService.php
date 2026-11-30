<?php

namespace MajidShafik\FilamentDynamicTheme\Services;

use Filament\Enums\ThemeMode;
use Filament\Support\Colors\Color;

class ThemePaletteService
{
    /**
     * @var list<int>
     */
    public const SHADES = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];

    public const DEFAULT_PRIMARY_HEX = '#3B7A62';

    public const DEFAULT_PRESET = 'warm_sand';

    public const HEX_REGEX = '/^#[0-9A-Fa-f]{6}$/';

    public static function normalizeHex(?string $hex): string
    {
        $candidate = strtoupper(trim((string) $hex));

        if ($candidate !== '' && ! str_starts_with($candidate, '#')) {
            $candidate = '#'.$candidate;
        }

        if (preg_match(self::HEX_REGEX, $candidate) === 1) {
            return $candidate;
        }

        return self::DEFAULT_PRIMARY_HEX;
    }

    public static function isValidHex(?string $hex): bool
    {
        return is_string($hex) && preg_match(self::HEX_REGEX, trim($hex)) === 1;
    }

    /**
     * Generate an 11-shade OKLCH palette (50..950) using Filament's official Color::generatePalette().
     *
     * @return array<int, string>
     */
    public static function generatePrimaryPalette(?string $hex): array
    {
        return Color::generatePalette(self::normalizeHex($hex));
    }

    /**
     * Resolve a gray palette from Filament's built-in curated neutral scales.
     *
     * @return array<int, string>
     */
    public static function resolveGrayPalette(?string $name): array
    {
        return match ($name) {
            'gray' => Color::Gray,
            'zinc' => Color::Zinc,
            'neutral' => Color::Neutral,
            'stone' => Color::Stone,
            default => Color::Slate,
        };
    }

    /**
     * Curated theme presets with matching surface, gray palette, and primary color.
     *
     * @return array<string, array{label: string, primary_color: string, gray_palette: string}>
     */
    public static function themePresetConfigs(): array
    {
        return [
            'warm_sand' => [
                'label' => 'Soft Warm Sand (Sage Green)',
                'primary_color' => '#3B7A62',
                'gray_palette' => 'stone',
            ],
            'ocean_breeze' => [
                'label' => 'Ocean Breeze (Sky Blue)',
                'primary_color' => '#0284C7',
                'gray_palette' => 'slate',
            ],
            'royal_indigo' => [
                'label' => 'Royal Indigo',
                'primary_color' => '#4F46E5',
                'gray_palette' => 'slate',
            ],
            'imperial_violet' => [
                'label' => 'Imperial Violet',
                'primary_color' => '#7C3AED',
                'gray_palette' => 'gray',
            ],
            'emerald_mint' => [
                'label' => 'Emerald Mint',
                'primary_color' => '#059669',
                'gray_palette' => 'gray',
            ],
            'warm_amber' => [
                'label' => 'Warm Amber',
                'primary_color' => '#D97706',
                'gray_palette' => 'stone',
            ],
            'crimson_rose' => [
                'label' => 'Crimson Rose',
                'primary_color' => '#BE123C',
                'gray_palette' => 'stone',
            ],
            'nordic_teal' => [
                'label' => 'Nordic Teal',
                'primary_color' => '#0F766E',
                'gray_palette' => 'slate',
            ],
            'bronze_espresso' => [
                'label' => 'Bronze Espresso',
                'primary_color' => '#9A5B25',
                'gray_palette' => 'stone',
            ],
            'midnight_cyan' => [
                'label' => 'Midnight Cyan',
                'primary_color' => '#0891B2',
                'gray_palette' => 'zinc',
            ],
            'modern_slate' => [
                'label' => 'Sharp Technical (Royal Blue)',
                'primary_color' => '#1D4ED8',
                'gray_palette' => 'slate',
            ],
            'crisp_paper' => [
                'label' => 'Noir / Crisp Paper',
                'primary_color' => '#3F3F46',
                'gray_palette' => 'zinc',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function themePresetOptions(): array
    {
        return array_map(
            static fn (array $config): string => $config['label'],
            self::themePresetConfigs(),
        );
    }

    /**
     * @return array{label: string, primary_color: string, gray_palette: string}|null
     */
    public static function themePresetConfig(?string $preset): ?array
    {
        if (! is_string($preset)) {
            return null;
        }

        return self::themePresetConfigs()[$preset] ?? null;
    }

    /**
     * @return array<string, string>
     */
    public static function grayPaletteOptions(): array
    {
        return [
            'slate' => __('filament-dynamic-theme::dynamic-theme.options.gray_palettes.slate'),
            'zinc' => __('filament-dynamic-theme::dynamic-theme.options.gray_palettes.zinc'),
            'gray' => __('filament-dynamic-theme::dynamic-theme.options.gray_palettes.gray'),
            'neutral' => __('filament-dynamic-theme::dynamic-theme.options.gray_palettes.neutral'),
            'stone' => __('filament-dynamic-theme::dynamic-theme.options.gray_palettes.stone'),
        ];
    }

    /**
     * Grouped fonts for Filament Select (English/Latin UI + Arabic & Bilingual).
     *
     * @return array<string, array<string, string>>
     */
    public static function fontOptionsGrouped(): array
    {
        return [
            'English / Latin UI Fonts' => [
                'Inter Variable' => 'Inter Variable (Filament Default)',
                'Plus Jakarta Sans' => 'Plus Jakarta Sans (Modern SaaS)',
                'DM Sans' => 'DM Sans (Clean Geometric)',
                'Poppins' => 'Poppins (Friendly & Rounded)',
                'Outfit' => 'Outfit (Contemporary UI)',
                'Manrope' => 'Manrope (Crisp Enterprise)',
                'Space Grotesk' => 'Space Grotesk (Technical Display)',
                'Public Sans' => 'Public Sans (Neutral & Accessible)',
                'Nunito' => 'Nunito (Soft Rounded)',
                'Roboto' => 'Roboto (Classic Material)',
            ],
            'Arabic & Bilingual Fonts' => [
                'Cairo' => 'Cairo (Modern Arabic & Latin)',
                'Tajawal' => 'Tajawal (Geometric Arabic)',
                'IBM Plex Sans Arabic' => 'IBM Plex Sans Arabic (Enterprise)',
                'Readex Pro' => 'Readex Pro (Balanced UI & Tables)',
                'Alexandria' => 'Alexandria (Contemporary Geometric)',
                'Almarai' => 'Almarai (Clean & Legible)',
                'Noto Sans Arabic' => 'Noto Sans Arabic (High Clarity)',
                'Noto Kufi Arabic' => 'Noto Kufi Arabic (Modern Kufi)',
                'Rubik' => 'Rubik (Bilingual Arabic/Latin)',
                'Vazirmatn' => 'Vazirmatn (Tabular Numbers & Data)',
                'Changa' => 'Changa (Technical Display)',
                'El Messiri' => 'El Messiri (Refined Classic)',
            ],
        ];
    }

    /**
     * Flat map of all supported fonts for validation and resolution.
     *
     * @return array<string, string>
     */
    public static function fontOptions(): array
    {
        return array_merge(...array_values(self::fontOptionsGrouped()));
    }

    /**
     * @return array<string, string>
     */
    public static function themeModeOptions(): array
    {
        return [
            ThemeMode::System->value => __('filament-dynamic-theme::dynamic-theme.options.theme_modes.system'),
            ThemeMode::Light->value => __('filament-dynamic-theme::dynamic-theme.options.theme_modes.light'),
            ThemeMode::Dark->value => __('filament-dynamic-theme::dynamic-theme.options.theme_modes.dark'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function densityOptions(): array
    {
        return [
            'comfortable' => __('filament-dynamic-theme::dynamic-theme.options.densities.comfortable'),
            'compact' => __('filament-dynamic-theme::dynamic-theme.options.densities.compact'),
            'ultra_compact' => __('filament-dynamic-theme::dynamic-theme.options.densities.ultra_compact'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function presetColors(): array
    {
        return [
            '#0F766E' => 'Teal (#0F766E)',
            '#1D4ED8' => 'Royal Blue (#1D4ED8)',
            '#4F46E5' => 'Indigo (#4F46E5)',
            '#D97706' => 'Amber (#D97706)',
            '#059669' => 'Emerald (#059669)',
            '#7C3AED' => 'Violet (#7C3AED)',
            '#BE123C' => 'Rose (#BE123C)',
            '#0284C7' => 'Sky (#0284C7)',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function buttonRadiusOptions(): array
    {
        return [
            'none' => __('filament-dynamic-theme::dynamic-theme.options.button_radii.none'),
            'sm' => __('filament-dynamic-theme::dynamic-theme.options.button_radii.sm'),
            'md' => __('filament-dynamic-theme::dynamic-theme.options.button_radii.md'),
            'lg' => __('filament-dynamic-theme::dynamic-theme.options.button_radii.lg'),
            'pill' => __('filament-dynamic-theme::dynamic-theme.options.button_radii.pill'),
        ];
    }

    public static function resolveButtonRadiusCss(?string $key): string
    {
        return match ($key) {
            'none' => '0px',
            'sm' => '0.375rem',
            'md' => '0.625rem',
            'lg' => '0.875rem',
            default => '9999px',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function sidebarIconColorModeOptions(): array
    {
        return [
            'auto' => __('filament-dynamic-theme::dynamic-theme.options.icon_color_modes.auto'),
            'custom' => __('filament-dynamic-theme::dynamic-theme.options.icon_color_modes.custom'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function sidebarItemRadiusOptions(): array
    {
        return [
            'sm' => __('filament-dynamic-theme::dynamic-theme.options.sidebar_item_radii.sm'),
            'md' => __('filament-dynamic-theme::dynamic-theme.options.sidebar_item_radii.md'),
            'lg' => __('filament-dynamic-theme::dynamic-theme.options.sidebar_item_radii.lg'),
            'pill' => __('filament-dynamic-theme::dynamic-theme.options.sidebar_item_radii.pill'),
        ];
    }

    public static function resolveThemeMode(?string $mode): ThemeMode
    {
        return match ($mode) {
            ThemeMode::Light->value => ThemeMode::Light,
            ThemeMode::Dark->value => ThemeMode::Dark,
            default => ThemeMode::System,
        };
    }

    /**
     * Compute readable contrasting foreground text color (#FFFFFF or #0F172A) for a HEX background.
     */
    public static function contrastingTextHex(string $hex): string
    {
        $normalized = self::normalizeHex($hex);

        return Color::isLight($normalized) ? '#0F172A' : '#FFFFFF';
    }
}
