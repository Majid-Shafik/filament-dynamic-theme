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

    public const SYSTEM_DEFAULT_PRESET = 'default';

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
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.warm_sand'),
                'primary_color' => '#3B7A62',
                'gray_palette' => 'stone',
            ],
            'ocean_breeze' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.ocean_breeze'),
                'primary_color' => '#0284C7',
                'gray_palette' => 'slate',
            ],
            'royal_indigo' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.royal_indigo'),
                'primary_color' => '#4F46E5',
                'gray_palette' => 'slate',
            ],
            'imperial_violet' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.imperial_violet'),
                'primary_color' => '#7C3AED',
                'gray_palette' => 'gray',
            ],
            'emerald_mint' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.emerald_mint'),
                'primary_color' => '#059669',
                'gray_palette' => 'gray',
            ],
            'warm_amber' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.warm_amber'),
                'primary_color' => '#D97706',
                'gray_palette' => 'stone',
            ],
            'crimson_rose' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.crimson_rose'),
                'primary_color' => '#BE123C',
                'gray_palette' => 'stone',
            ],
            'nordic_teal' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.nordic_teal'),
                'primary_color' => '#0F766E',
                'gray_palette' => 'slate',
            ],
            'bronze_espresso' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.bronze_espresso'),
                'primary_color' => '#9A5B25',
                'gray_palette' => 'stone',
            ],
            'midnight_cyan' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.midnight_cyan'),
                'primary_color' => '#0891B2',
                'gray_palette' => 'zinc',
            ],
            'modern_slate' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.modern_slate'),
                'primary_color' => '#1D4ED8',
                'gray_palette' => 'slate',
            ],
            'crisp_paper' => [
                'label' => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.crisp_paper'),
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
        return [
            self::SYSTEM_DEFAULT_PRESET => __('filament-dynamic-theme::dynamic-theme.options.theme_presets.default'),
            ...array_map(
                static fn (array $config): string => $config['label'],
                self::themePresetConfigs(),
            ),
        ];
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
            '#0F766E' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#0F766E'),
            '#1D4ED8' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#1D4ED8'),
            '#4F46E5' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#4F46E5'),
            '#D97706' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#D97706'),
            '#059669' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#059669'),
            '#7C3AED' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#7C3AED'),
            '#BE123C' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#BE123C'),
            '#0284C7' => __('filament-dynamic-theme::dynamic-theme.options.preset_colors.#0284C7'),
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
