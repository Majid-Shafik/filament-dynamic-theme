# Filament Dynamic Theme

[![Latest Version on Packagist](https://img.shields.io/packagist/v/majid-shafik/filament-dynamic-theme.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-dynamic-theme)
[![Total Downloads](https://img.shields.io/packagist/dt/majid-shafik/filament-dynamic-theme.svg?style=flat-square)](https://packagist.org/packages/majid-shafik/filament-dynamic-theme)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE.md)

An enterprise-grade **Dynamic Theme & Design System** plugin for **Filament 5** (Laravel 12/13, Livewire 4, Tailwind CSS 4) by **Majid Shafik**.

Change your entire panel's visual identity, 11-shade OKLCH color palette (`50–950`), surface preset, typography, density (`comfortable` / `compact` / `ultra_compact`), button & sidebar corner radius, and sidebar icon coloring **at runtime from the database** — with **zero `npm run build` required after saving**.

![Filament Dynamic Theme — Warm Sand Light (English)](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/01-en-warm-sand-light.png)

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

## Screenshots

### English (LTR)
| Theme Settings (Warm Sand Light) | Data Table (Ocean Breeze Compact) |
| --- | --- |
| ![Warm Sand Light](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/01-en-warm-sand-light.png) | ![Ocean Breeze Light](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/02-en-ocean-breeze-table.png) |

| Dark Mode Settings (Crimson Rose) | Dark Mode Ultra Compact (Royal Indigo) |
| --- | --- |
| ![Crimson Rose Dark](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/03-en-crimson-rose-dark.png) | ![Royal Indigo Dark](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/04-en-royal-indigo-dark-table.png) |

### Arabic (RTL)
| Theme Settings (Emerald Mint Light) | Data Table (Warm Amber Compact) |
| --- | --- |
| ![Emerald Mint Light](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/05-ar-emerald-mint-light.png) | ![Warm Amber Light](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/06-ar-warm-amber-table.png) |

| Dark Mode Settings (Imperial Violet) | Data Table (Nordic Teal Comfortable) |
| --- | --- |
| ![Imperial Violet Dark](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/07-ar-imperial-violet-dark.png) | ![Nordic Teal Light](https://raw.githubusercontent.com/Majid-Shafik/filament-dynamic-theme/main/art/08-ar-nordic-teal-table.png) |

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

If your panel does not have a custom Vite theme yet, generate one first:

```bash
php artisan make:filament-theme
```

In `resources/css/filament/admin/theme.css`, import the package theme after Filament's base theme:

```css
@import '../../../../vendor/filament/filament/resources/css/theme.css';

@source '../../../../app/Filament/**/*';
@source '../../../../resources/views/filament/**/*';

@import '../../../../vendor/majid-shafik/filament-dynamic-theme/resources/css/theme.css';
```

Make sure `resources/css/filament/admin/theme.css` is registered in `vite.config.js` inside the `input` array:

```js
laravel({
    input: [
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/css/filament/admin/theme.css',
    ],
    refresh: true,
})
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

## Authorization & Filament Shield

Control access to `ThemeSettingsPage` using a permission name (e.g. with **Filament Shield** / **Spatie Permission**) or a custom closure:

```php
FilamentDynamicThemePlugin::make()
    // Option A: Permission string (works seamlessly with Filament Shield)
    ->permission('View:ThemeSettingsPage')

    // Option B: Custom closure
    ->canAccess(fn (): bool => auth()->user()?->hasRole('super_admin') ?? false)
```

You can also set `authorization.permission` in `config/filament-dynamic-theme.php`. All mutating actions (`save`, `restoreDefaults`, `exportJson`) enforce `abort_unless(static::canAccess(), 403)`.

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
