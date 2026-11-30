<?php

namespace MajidShafik\FilamentDynamicTheme;

use Closure;
use Filament\Contracts\Plugin;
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

        $permission = $this->getPermission();
        if (is_string($permission) && $permission !== '') {
            return (bool) (auth()->user()?->can($permission) ?? false);
        }

        return auth()->check();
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
                if (! ($settings['is_active'] ?? true)) {
                    return;
                }

                $panel->defaultThemeMode(ThemePaletteService::resolveThemeMode($settings['default_theme_mode']));
            })
            ->font(function (): string {
                $settings = ThemeSetting::resolved();

                return ($settings['is_active'] ?? true) ? $settings['font_family'] : 'Inter Variable';
            })
            ->colors(function (): array {
                $settings = ThemeSetting::resolved();

                if (! ($settings['is_active'] ?? true)) {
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
                function (): HtmlString {
                    $settings = ThemeSetting::resolved();

                    if (! ($settings['is_active'] ?? true)) {
                        return new HtmlString('<script>document.documentElement.dataset.wfmsActive = "0"; delete document.documentElement.dataset.wfmsPreset; delete document.documentElement.dataset.wfmsDensity; delete document.documentElement.dataset.wfmsBtnRadius; delete document.documentElement.dataset.wfmsIconColoring; delete document.documentElement.dataset.wfmsNavRadius; document.documentElement.style.removeProperty("--wfms-icon-color");</script>');
                    }

                    $iconColorScript = $settings['sidebar_icon_coloring'] && $settings['sidebar_icon_color'] !== null
                        ? sprintf('document.documentElement.style.setProperty("--wfms-icon-color", %s);', json_encode($settings['sidebar_icon_color']))
                        : 'document.documentElement.style.removeProperty("--wfms-icon-color");';

                    $navRadius = $settings['sidebar_item_rounded'] ? $settings['sidebar_item_radius'] : 'none';

                    return new HtmlString(sprintf(
                        '<script>document.documentElement.dataset.wfmsActive = "1"; document.documentElement.dataset.wfmsPreset = %s; document.documentElement.dataset.wfmsDensity = %s; document.documentElement.dataset.wfmsBtnRadius = %s; document.documentElement.dataset.wfmsIconColoring = %s; document.documentElement.dataset.wfmsNavRadius = %s; %s</script>',
                        json_encode($settings['theme_preset']),
                        json_encode($settings['density']),
                        json_encode($settings['button_radius']),
                        json_encode($settings['sidebar_icon_coloring'] ? '1' : '0'),
                        json_encode($navRadius),
                        $iconColorScript,
                    ));
                },
            );
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
