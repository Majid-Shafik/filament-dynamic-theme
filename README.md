# Filament Dynamic Theme

[![Latest Version on Packagist](https://img.shields.io/packagist/v/majid-shafik/filament-dynamic-theme.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-dynamic-theme)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE.md)

An enterprise-grade **Dynamic Theme & Design System** plugin for **Filament 5** (Laravel 12/13, Livewire 4, Tailwind CSS 4) by **Majid Shafik**.

Change your entire panel's visual identity, 11-shade OKLCH color palette (`50–950`), surface preset, typography, density (`comfortable` / `compact` / `ultra_compact`), button & sidebar corner radius, and sidebar icon coloring **at runtime from the database** — with **zero `npm run build` required after saving**.

![Filament Dynamic Theme Banner](art/banner.png)

---

## Key Features

- **Runtime OKLCH 11-Shade Palette (`50–950`)**: Pick any color via ColorPicker, HEX input, or quick brand presets; generates all 11 shades via Filament's official `Color::generatePalette()` and applies them immediately across buttons, links, active sidebar items, tabs, inputs, badges, pagination, and charts.
- **12 Curated Surface & Color Presets (Light + Dark)**:
  - `warm_sand` (Soft Warm Sand — Sage Green)
  - `ocean_breeze`, `royal_indigo`, `imperial_violet`, `emerald_mint`, `warm_amber`, `crimson_rose`, `nordic_teal`, `bronze_espresso`, `midnight_cyan`, `modern_slate` (Sharp Technical), `crisp_paper` (Noir)
- **3 Interface Density Modes**:
  - **Comfortable**: Balanced spacious layout
  - **Compact**: Calibrated to Filament's `compact=1` (~41px table rows, 32px inputs/buttons) with a quick toggle right in the top section
  - **Ultra Compact**: Maximum data density for enterprise tables & forms
- **Fine-Grained UI Controls**:
  - **Button Corner Radius**: `none` (`0px`), `sm` (`6px`), `md` (`10px`), `lg` (`14px`), `pill` (`9999px`)
  - **Sidebar Highlight Radius**: Toggle rounded sidebar highlight on/off and select `sm`, `md`, `lg`, or `pill`
  - **Sidebar Icon Coloring**: Toggle colorized sidebar icons with **Auto** (tracks primary theme color in Light & Dark modes) or **Custom HEX**
  - **Striped Table Rows**: Automatically tinted with a subtle `4.5%` / `7%` primary color mix
- **22 Grouped English & Arabic Fonts**:
  - **English / Latin UI**: `Inter Variable`, `Plus Jakarta Sans`, `DM Sans`, `Poppins`, `Outfit`, `Manrope`, `Space Grotesk`, `Public Sans`, `Nunito`, `Roboto`
  - **Arabic & Bilingual**: `Cairo`, `Tajawal`, `IBM Plex Sans Arabic`, `Readex Pro`, `Alexandria`, `Almarai`, `Noto Sans Arabic`, `Noto Kufi Arabic`, `Rubik`, `Vazirmatn`, `Changa`, `El Messiri`
- **Global or Per-User Theme Scope**: Keep a single unified theme for enterprise/government panels (`perUser(false)` default) or allow each user to customize their own theme (`->perUser(true)`).
- **Full RTL & LTR Parity**: Built with CSS logical properties (`padding-inline`, `padding-block`, `border-inline-end`)
- **Upgrade-Safe Architecture**: Zero `vendor/` edits, zero Blade view overrides — targets only Filament v5's official `.fi-*` hooks and `Panel` APIs
- **Live Preview & JSON Export**: Real-time 50–950 palette and component preview before saving, plus one-click JSON export

![Presets Showcase](art/presets-showcase.png)
![Compact & Dark Mode](art/compact-dark-mode.png)

---

## Installation

Install the package via Composer:

```bash
composer require majid-shafik/filament-dynamic-theme
```

Publish and run the migration (and optionally publish the config file):

```bash
php artisan vendor:publish --tag="filament-dynamic-theme-migrations"
php artisan migrate

# Optional: publish config
php artisan vendor:publish --tag="filament-dynamic-theme-config"
```

### Register the Vite Theme CSS

In your Filament panel's `theme.css` (e.g. `resources/css/filament/admin/theme.css`), import the package theme after Filament's base theme:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';

@source '../../../../app/Filament/**/*';
@source '../../../../resources/views/filament/**/*';

@import '../../../../vendor/majid-shafik/filament-dynamic-theme/resources/css/theme.css';
```

Then run `npm run build` once. After that, all runtime color, preset, font, density, radius, and icon changes apply instantly without rebuilding CSS.

---

## Usage

Register `FilamentDynamicThemePlugin` in your `AdminPanelProvider`:

```php
use MajidShafik\FilamentDynamicTheme\FilamentDynamicThemePlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        // ...
        ->viteTheme('resources/css/filament/admin/theme.css')
        ->plugin(
            FilamentDynamicThemePlugin::make()
                ->canAccess(fn (): bool => auth()->user()?->hasRole('super_admin') ?? false)
                ->perUser(false) // Set true to let each user customize their own theme
                ->navigationGroup('Settings')
                ->navigationSort(15)
                ->withExportImport(true)
        );
}
```

---

## Configuration

See `config/filament-dynamic-theme.php` to customize:
- `table_name` (default: `theme_settings`)
- `cache_key` & `cache_ttl`
- `defaults` (fallback values before any DB record is saved)
- `navigation` (`group`, `label`, `sort`)
- `features.export_import`

---

## Credits

- **Majid Shafik** ([GitHub](https://github.com/Majid-Shafik))

## License

The MIT License (MIT). Please see [LICENSE.md](LICENSE.md) for more information.
