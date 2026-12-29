# Changelog

All notable changes to `filament-dynamic-theme` will be documented in this file.

## 1.2.8 - 2026-12-29

### Fixed
- Apply selected `font_family` and `default_theme_mode` when saving with the System Default (`default`) preset, while keeping native Filament colors and surfaces untouched.

## 1.2.7 - 2026-12-29

### Refactored
- Extracted runtime theme script and default-density CSS rendering from `FilamentDynamicThemePlugin` into `Services\ThemeRuntimeRenderer` to reduce class method count and cognitive complexity with zero public API changes.

## 1.2.6 - 2026-12-29

### Fixed
- Keep `data-wfms-active="0"` whenever `theme_preset` is `'default'` so Warm Sand canvas, surface, input, and pill overrides never bleed into the native Filament theme (even before rebuilding Vite assets).
- Inject scoped flat density and sidebar icon coloring rules at runtime via `<style id="wfms-default-density-style">` when Compact / Ultra Compact or icon coloring is enabled on the `default` preset, and simplify `components.css` selectors accordingly.

## 1.2.5 - 2026-12-29

### Changed
- Added selectable `default` ("System Default / الثيم الافتراضي للنظام") preset option and pre-selected it on Restore Defaults / initial load (`selectablePlaceholder(false)`), allowing users to enable Compact / Ultra Compact density on top of the native Filament theme without overriding its colors, font, or mode.
- Separated density spacing CSS rules from custom visual preset overrides in `resources/css/components.css`.

### Fixed
- Use `Filament::auth()` instead of `auth()` in `FilamentDynamicThemePlugin::evaluateCanAccess()` for panel-aware guard resolution.

## 1.2.4 - 2026-12-15

### Added
- Added **Import JSON** (`importJson`) modal action alongside **Export JSON**, validating all imported theme fields against `ThemePaletteService` allow-lists before saving.

### Fixed
- Re-apply `data-wfms-*` attributes and `--wfms-icon-color` on `livewire:navigated` and `PanelsRenderHook::BODY_END` so the dynamic theme persists across Filament SPA (`->spa()`) navigations without requiring `Ctrl+F5`.

## 1.2.3 - 2026-12-01

### Changed
- **Preserve Existing Panel Theme on Install**: `is_active` now defaults to `false` before any settings are saved, and `theme_preset` displays a "System Default — Select a theme to customize" placeholder until the user explicitly chooses a theme and clicks Save.

## 1.2.2 - 2026-12-01

### Improved
- Keep `sidebar_icon_color_mode` and `sidebar_item_radius` visible and disabled (`->disabled(...)`) when their toggles are off so the 2-column layout stays balanced.

## 1.2.2 - 2026-12-01

### Improved
- Keep `sidebar_icon_color_mode` and `sidebar_item_radius` visible and disabled (`->disabled(...)`) when their toggles are off so the 2-column layout stays balanced.

## 1.2.1 - 2026-12-01

### Fixed
- Prevent `Undefined array key "is_active"` when upgrading from v1.x with a warm cache by merging `$defaults` in `ThemeSetting::resolved()`, bumping default `cache_key` to `v2`, and adding defensive null-coalescing in `FilamentDynamicThemePlugin`.
- Added idempotent incremental migration `add_is_active_to_theme_settings_table` for seamless upgrades from earlier releases.

## 1.2.0 - 2026-11-30

### Changed
- **True Native Restore**: Clicking "Restore Defaults" now disables all custom theme overrides (`is_active = false`, `data-wfms-active="0"`), returning the panel's colors, typography, buttons, tables, density, and sidebar to stock Filament defaults until settings are saved again.

## 1.1.1 - 2026-11-30

### Fixed
- Localized all 12 theme preset names and 8 quick brand color labels in English and Arabic.
- Clarified `vite.config.js` `input` registration in `README.md`.

## 1.1.0 - 2026-11-30

### Added
- Configurable permission-based access control (`->permission('...')` and `authorization.permission` config) for seamless **Filament Shield** & Spatie Permission integration.
- Grouped English/Latin and Arabic font families (22 fonts total) in the font selector.
- Configurable global vs. per-user theme scope (`->perUser(true)` / `per_user` config) with `user_id` column support.
- Full `options` localization in English and Arabic.
- Absolute GitHub raw image URLs in `README.md` for clean rendering on `filamentphp.com/plugins`.

## 1.0.0 - 2026-11-30

### Added
- Initial release of `majid-shafik/filament-dynamic-theme` for Filament 5.
- Runtime OKLCH 11-shade (`50–950`) primary color generation with ColorPicker, HEX input, and brand presets.
- 12 curated Light & Dark surface presets (`warm_sand`, `ocean_breeze`, `royal_indigo`, `imperial_violet`, `emerald_mint`, `warm_amber`, `crimson_rose`, `nordic_teal`, `bronze_espresso`, `midnight_cyan`, `modern_slate`, `crisp_paper`).
- 3 density modes (`comfortable`, `compact`, `ultra_compact`) with quick Compact toggle.
- Button corner radius and sidebar highlight radius controls (`none`, `sm`, `md`, `lg`, `pill`).
- Optional sidebar icon coloring (`auto` or `custom` HEX).
- Subtle theme-tinted striped table rows (`->striped()`).
- 14 Arabic & Latin fonts via Filament's official font provider.
- Live preview card and JSON export action.
