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

        $payload = $isActive
            ? [
                'active' => true,
                'preset' => (string) $settings['theme_preset'],
                'density' => (string) $settings['density'],
                'btnRadius' => (string) $settings['button_radius'],
                'iconColoring' => (bool) $settings['sidebar_icon_coloring'],
                'navRadius' => (string) ($settings['sidebar_item_rounded'] ? $settings['sidebar_item_radius'] : 'none'),
                'iconColor' => $settings['sidebar_icon_coloring'] ? $settings['sidebar_icon_color'] : null,
            ]
            : ['active' => false];

        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (! $includeInitializer) {
            return new HtmlString("<script>window.__wfmsTheme = {$jsonPayload}; window.__wfmsApplyTheme && window.__wfmsApplyTheme();</script>");
        }

        return new HtmlString(<<<HTML
<script>
window.__wfmsTheme = {$jsonPayload};
window.__wfmsApplyTheme = function () {
    var t = window.__wfmsTheme;
    var root = document.documentElement;
    if (!t || !root) return;
    if (!t.active) {
        root.dataset.wfmsActive = "0";
        delete root.dataset.wfmsPreset;
        delete root.dataset.wfmsDensity;
        delete root.dataset.wfmsBtnRadius;
        delete root.dataset.wfmsIconColoring;
        delete root.dataset.wfmsNavRadius;
        root.style.removeProperty("--wfms-icon-color");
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
