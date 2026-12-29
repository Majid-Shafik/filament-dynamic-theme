<?php

namespace MajidShafik\FilamentDynamicTheme;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use MajidShafik\FilamentDynamicTheme\Models\ThemeSetting;
use MajidShafik\FilamentDynamicTheme\Pages\ThemeSettingsPage;
use MajidShafik\FilamentDynamicTheme\Services\ThemePaletteService;

class FilamentDynamicThemePlugin implements Plugin
{
    protected ?Closure $canAccessCallback = null;

    protected ?string $navigationGroup = null;

    protected ?string $navigationLabel = null;

    protected ?int $navigationSort = null;

    protected bool $exportImportEnabled = true;

    protected ?bool $perUserEnabled = null;

    protected ?string $permission = null;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-dynamic-theme';
    }

    public function canAccess(Closure $callback): static
    {
        $this->canAccessCallback = $callback;

        return $this;
    }

    public function permission(?string $permission): static
    {
        $this->permission = $permission;

        return $this;
    }

    public function getPermission(): ?string
    {
        return $this->permission ?? config('filament-dynamic-theme.authorization.permission');
    }

    public function evaluateCanAccess(): bool
    {
        if ($this->canAccessCallback instanceof Closure) {
            return (bool) ($this->canAccessCallback)();
        }

        $guard = Filament::auth();
        $permission = $this->getPermission();
        if (is_string($permission) && $permission !== '') {
            return (bool) ($guard->user()?->can($permission) ?? false);
        }

        return $guard->check();
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup ?? config('filament-dynamic-theme.navigation.group');
    }

    public function navigationLabel(?string $label): static
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function getNavigationLabel(): ?string
    {
        return $this->navigationLabel ?? config('filament-dynamic-theme.navigation.label');
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort ?? config('filament-dynamic-theme.navigation.sort', 15);
    }

    public function withExportImport(bool $enabled = true): static
    {
        $this->exportImportEnabled = $enabled;

        return $this;
    }

    public function isExportImportEnabled(): bool
    {
        return $this->exportImportEnabled && (bool) config('filament-dynamic-theme.features.export_import', true);
    }

    public function perUser(bool $enabled = true): static
    {
        $this->perUserEnabled = $enabled;

        return $this;
    }

    public function isPerUserEnabled(): bool
    {
        return $this->perUserEnabled ?? (bool) config('filament-dynamic-theme.per_user', false);
    }

    public function register(Panel $panel): void
    {
        $panel
            ->pages([
                ThemeSettingsPage::class,
            ])
            ->darkMode(true)
            ->bootUsing(function (Panel $panel): void {
                $settings = ThemeSetting::resolved();
                if (! $this->isCustomPresetActive($settings)) {
                    return;
                }

                $panel->defaultThemeMode(ThemePaletteService::resolveThemeMode($settings['default_theme_mode']));
            })
            ->font(function (): string {
                $settings = ThemeSetting::resolved();

                return $this->isCustomPresetActive($settings) ? $settings['font_family'] : 'Inter Variable';
            })
            ->colors(function (): array {
                $settings = ThemeSetting::resolved();

                if (! $this->isCustomPresetActive($settings)) {
                    return [];
                }

                return [
                    'primary' => ThemePaletteService::generatePrimaryPalette($settings['primary_color']),
                    'gray' => ThemePaletteService::resolveGrayPalette($settings['gray_palette']),
                    'info' => Color::Sky,
                    'success' => Color::Emerald,
                    'warning' => Color::Amber,
                    'danger' => Color::Rose,
                ];
            })
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => $this->renderThemeScript(includeInitializer: true),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => $this->renderThemeScript(includeInitializer: false),
            );
    }

    /**
     * @param  array<string, mixed>  $settings
     */
    protected function isCustomPresetActive(array $settings): bool
    {
        return (bool) ($settings['is_active'] ?? true)
            && ($settings['theme_preset'] ?? null) !== ThemePaletteService::SYSTEM_DEFAULT_PRESET;
    }

    protected function renderThemeScript(bool $includeInitializer): HtmlString
    {
        $settings = ThemeSetting::resolved();
        $isActive = (bool) ($settings['is_active'] ?? true);
        $isCustomPreset = $this->isCustomPresetActive($settings);
        $density = (string) $settings['density'];
        $isCompactDensity = $isActive && in_array($density, ['compact', 'ultra_compact'], true);
        $iconColoring = $isActive && (bool) $settings['sidebar_icon_coloring'];
        $iconColor = $iconColoring ? $settings['sidebar_icon_color'] : null;

        $payload = $isCustomPreset
            ? [
                'active' => true,
                'preset' => (string) $settings['theme_preset'],
                'density' => $density,
                'btnRadius' => (string) $settings['button_radius'],
                'iconColoring' => $iconColoring,
                'navRadius' => (string) ($settings['sidebar_item_rounded'] ? $settings['sidebar_item_radius'] : 'none'),
                'iconColor' => $iconColor,
            ]
            : [
                'active' => false,
                'density' => $isCompactDensity ? $density : null,
                'iconColoring' => $iconColoring,
                'iconColor' => $iconColor,
            ];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (! $includeInitializer) {
            return new HtmlString("<script>window.__wfmsTheme = {$jsonPayload}; window.__wfmsApplyTheme && window.__wfmsApplyTheme();</script>");
        }

        $inlineStyle = '';
        if (! $isCustomPreset && ($isCompactDensity || $iconColoring)) {
            $css = '';
            if ($isCompactDensity) {
                $scope = ":is(:root[data-wfms-density='compact'], :root[data-wfms-density='ultra_compact'])";
                $css .= <<<CSS
{$scope} .fi-sidebar-item-btn { padding-block: var(--wfms-nav-py); }
{$scope} .fi-section-header { padding-inline: var(--wfms-section-pad); }
{$scope} .fi-section-content { padding: var(--wfms-section-pad); }
{$scope} .fi-wi-stats-overview-stat { padding: var(--wfms-card-pad); }
{$scope} .fi-main { padding-inline: var(--wfms-main-px); }
{$scope} .fi-page-content { row-gap: var(--wfms-page-gap); }
{$scope} .fi-ta-header-toolbar, {$scope} .fi-pagination { padding-block: var(--wfms-toolbar-py); padding-inline: var(--wfms-toolbar-px); }
{$scope} .fi-ta-table > thead > tr > th, {$scope} .fi-ta-header-cell, {$scope} .fi-ta-table > tbody > tr > .fi-ta-selection-cell, {$scope} .fi-ta-table > tbody > tr > .fi-ta-cell:has(.fi-ta-record-checkbox), {$scope} .fi-ta-table > tbody > tr > .fi-ta-cell:has(.fi-ta-actions), {$scope} .fi-ta-table .fi-ta-actions-cell, {$scope} .fi-ta-table .fi-ta-text:not(.fi-inline), {$scope} .fi-ta-table.fi-ta-table-stacked-on-mobile .fi-ta-text, {$scope} .fi-ta-table .fi-ta-icon:not(.fi-inline), {$scope} .fi-ta-table .fi-ta-toggle, {$scope} .fi-ta-table .fi-ta-select, {$scope} .fi-ta-table .fi-ta-text-input, {$scope} .fi-ta-table .fi-ta-color, {$scope} .fi-ta-table .fi-ta-image { padding-block: var(--wfms-cell-py); padding-inline: var(--wfms-cell-px); }
{$scope} .fi-ta-table .fi-ta-cell { padding: 0; }
{$scope} .fi-ta-table .fi-ta-cell > .fi-ta-actions { padding-block: 0; padding-inline: 0; }
{$scope} .fi-input-wrp .fi-input, {$scope} .fi-input-wrp select.fi-select-input, {$scope} .fi-input-wrp .fi-select-input-btn { padding-block: var(--wfms-input-py); }
{$scope} .fi-input-wrp .fi-select-input div[x-ref='select'], {$scope} .fi-input-wrp .fi-select-input .fi-select-input-btn { min-height: var(--wfms-select-min-h); }
{$scope} .fi-fo-field { row-gap: var(--wfms-field-gap); }
{$scope} .fi-fo-toggle-buttons:not(.fi-btn-group) { gap: var(--wfms-toggle-gap); }
{$scope} .fi-sc-wizard-header-step-btn { padding-block: var(--wfms-wizard-step-py); padding-inline: var(--wfms-wizard-step-px); }
{$scope} .fi-sc-wizard.fi-contained .fi-sc-wizard-step.fi-active { padding: var(--wfms-wizard-pad); }
{$scope} .fi-sc-wizard.fi-contained .fi-sc-wizard-footer { padding-inline: var(--wfms-wizard-pad); padding-bottom: var(--wfms-wizard-pad); }
{$scope} .fi-btn:not(.fi-size-xs) { padding-block: var(--wfms-btn-py); padding-inline: var(--wfms-btn-px); }
CSS;
            }
            if ($iconColoring) {
                $css .= "\n:root[data-wfms-icon-coloring='1'] .fi-sidebar-item-btn > .fi-icon, :root[data-wfms-icon-coloring='1'] .fi-sidebar-group-btn > .fi-icon { color: var(--wfms-icon-color); }";
            }
            $inlineStyle = "<style id=\"wfms-default-density-style\">\n{$css}\n</style>\n";
        }

        return new HtmlString(<<<HTML
{$inlineStyle}<script>
window.__wfmsTheme = {$jsonPayload};
window.__wfmsApplyTheme = function () {
    var t = window.__wfmsTheme;
    var root = document.documentElement;
    if (!t || !root) return;
    if (!t.active) {
        root.dataset.wfmsActive = "0";
        delete root.dataset.wfmsPreset;
        delete root.dataset.wfmsBtnRadius;
        delete root.dataset.wfmsNavRadius;
        if (t.density) {
            root.dataset.wfmsDensity = t.density;
        } else {
            delete root.dataset.wfmsDensity;
        }
        if (t.iconColoring) {
            root.dataset.wfmsIconColoring = "1";
            if (t.iconColor) {
                root.style.setProperty("--wfms-icon-color", t.iconColor);
            } else {
                root.style.removeProperty("--wfms-icon-color");
            }
        } else {
            delete root.dataset.wfmsIconColoring;
            root.style.removeProperty("--wfms-icon-color");
        }
        return;
    }
    root.dataset.wfmsActive = "1";
    root.dataset.wfmsPreset = t.preset;
    root.dataset.wfmsDensity = t.density;
    root.dataset.wfmsBtnRadius = t.btnRadius;
    root.dataset.wfmsIconColoring = t.iconColoring ? "1" : "0";
    root.dataset.wfmsNavRadius = t.navRadius;
    if (t.iconColor) {
        root.style.setProperty("--wfms-icon-color", t.iconColor);
    } else {
        root.style.removeProperty("--wfms-icon-color");
    }
};
window.__wfmsApplyTheme();
if (!window.__wfmsNavBound) {
    window.__wfmsNavBound = true;
    document.addEventListener("livewire:navigated", function () {
        window.__wfmsApplyTheme && window.__wfmsApplyTheme();
    });
}
</script>
HTML);
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
