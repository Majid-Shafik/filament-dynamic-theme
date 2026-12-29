<?php

namespace MajidShafik\FilamentDynamicTheme\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use MajidShafik\FilamentDynamicTheme\FilamentDynamicThemePlugin;
use MajidShafik\FilamentDynamicTheme\Models\ThemeSetting;
use MajidShafik\FilamentDynamicTheme\Services\ThemePaletteService;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class ThemeSettingsPage extends Page
{
    use InteractsWithFormActions;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return FilamentDynamicThemePlugin::get()->evaluateCanAccess();
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return FilamentDynamicThemePlugin::get()->getNavigationGroup()
            ?? __('filament-dynamic-theme::dynamic-theme.navigation.group');
    }

    public static function getNavigationLabel(): string
    {
        return FilamentDynamicThemePlugin::get()->getNavigationLabel()
            ?? __('filament-dynamic-theme::dynamic-theme.navigation.label');
    }

    public static function getNavigationSort(): ?int
    {
        return FilamentDynamicThemePlugin::get()->getNavigationSort();
    }

    public function getTitle(): string
    {
        return __('filament-dynamic-theme::dynamic-theme.navigation.title');
    }

    public function mount(): void
    {
        $settings = ThemeSetting::resolved();

        $this->form->fill([
            'theme_preset' => $settings['is_active'] ? $settings['theme_preset'] : ThemePaletteService::SYSTEM_DEFAULT_PRESET,
            'primary_color' => $settings['primary_color'],
            'primary_color_hex' => $settings['primary_color'],
            'preset_color' => array_key_exists($settings['primary_color'], ThemePaletteService::presetColors())
                ? $settings['primary_color']
                : null,
            'gray_palette' => $settings['gray_palette'],
            'default_theme_mode' => $settings['default_theme_mode'],
            'font_family' => $settings['font_family'],
            'density' => $settings['density'],
            'button_radius' => $settings['button_radius'],
            'sidebar_icon_coloring' => (bool) $settings['sidebar_icon_coloring'],
            'sidebar_icon_color_mode' => $settings['sidebar_icon_color'] !== null ? 'custom' : 'auto',
            'sidebar_icon_color' => $settings['sidebar_icon_color'] ?? $settings['primary_color'],
            'sidebar_item_rounded' => (bool) $settings['sidebar_item_rounded'],
            'sidebar_item_radius' => $settings['sidebar_item_radius'],
            'compact_mode' => in_array($settings['density'], ['compact', 'ultra_compact'], true),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->alignment(Alignment::Start)
                    ->key('form-actions'),
            ]);
    }

    /**
     * @return array<Action>
     */
    public function getFormActions(): array
    {
        $actions = [
            Action::make('save')
                ->label(__('filament-dynamic-theme::dynamic-theme.actions.save'))
                ->icon(Heroicon::OutlinedCheck)
                ->submit('save')
                ->keyBindings(['mod+s']),
            Action::make('restore_defaults')
                ->label(__('filament-dynamic-theme::dynamic-theme.actions.restore'))
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading(__('filament-dynamic-theme::dynamic-theme.actions.restore_heading'))
                ->modalDescription(__('filament-dynamic-theme::dynamic-theme.actions.restore_description'))
                ->modalSubmitActionLabel(__('filament-dynamic-theme::dynamic-theme.actions.restore_confirm'))
                ->action('restoreDefaults'),
        ];

        if (FilamentDynamicThemePlugin::get()->isExportImportEnabled()) {
            $actions[] = Action::make('export_json')
                ->label(__('filament-dynamic-theme::dynamic-theme.actions.export_json'))
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action('exportJson');

            $actions[] = Action::make('import_json')
                ->label(__('filament-dynamic-theme::dynamic-theme.actions.import_json'))
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('gray')
                ->modalHeading(__('filament-dynamic-theme::dynamic-theme.actions.import_heading'))
                ->modalDescription(__('filament-dynamic-theme::dynamic-theme.actions.import_description'))
                ->modalSubmitActionLabel(__('filament-dynamic-theme::dynamic-theme.actions.import_submit'))
                ->schema([
                    Textarea::make('json')
                        ->label(__('filament-dynamic-theme::dynamic-theme.actions.import_label'))
                        ->rows(10)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->importJson((string) ($data['json'] ?? ''));
                });
        }

        return $actions;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('filament-dynamic-theme::dynamic-theme.sections.colors'))
                    ->description(__('filament-dynamic-theme::dynamic-theme.sections.colors_description'))
                    ->icon(Heroicon::OutlinedPaintBrush)
                    ->schema([
                        Select::make('theme_preset')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.theme_preset'))
                            ->placeholder(__('filament-dynamic-theme::dynamic-theme.fields.theme_preset_placeholder'))
                            ->options(ThemePaletteService::themePresetOptions())
                            ->selectablePlaceholder(false)
                            ->native(false)
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $preset = ThemePaletteService::themePresetConfig($state);
                                if ($preset !== null) {
                                    $hex = ThemePaletteService::normalizeHex($preset['primary_color']);
                                    $set('gray_palette', $preset['gray_palette']);
                                    $set('primary_color', $hex);
                                    $set('primary_color_hex', $hex);
                                    $set('preset_color', array_key_exists($hex, ThemePaletteService::presetColors()) ? $hex : null);
                                }
                            }),
                        Toggle::make('compact_mode')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.compact_mode'))
                            ->helperText(__('filament-dynamic-theme::dynamic-theme.fields.compact_mode_help'))
                            ->inline(false)
                            ->live()
                            ->dehydrated(false)
                            ->afterStateUpdated(function (Set $set, Get $get, bool $state): void {
                                if ($state) {
                                    $current = (string) $get('density');
                                    $set('density', $current === 'ultra_compact' ? 'ultra_compact' : 'compact');

                                    return;
                                }

                                $set('density', 'comfortable');
                            }),
                        ColorPicker::make('primary_color')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.primary_color'))
                            ->hex()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (ThemePaletteService::isValidHex($state)) {
                                    $hex = ThemePaletteService::normalizeHex($state);
                                    $set('primary_color_hex', $hex);
                                    $set('preset_color', array_key_exists($hex, ThemePaletteService::presetColors()) ? $hex : null);
                                }
                            }),
                        TextInput::make('primary_color_hex')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.primary_color_hex'))
                            ->placeholder('#0F766E')
                            ->required()
                            ->regex(ThemePaletteService::HEX_REGEX)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (ThemePaletteService::isValidHex($state)) {
                                    $hex = ThemePaletteService::normalizeHex($state);
                                    $set('primary_color', $hex);
                                    $set('primary_color_hex', $hex);
                                    $set('preset_color', array_key_exists($hex, ThemePaletteService::presetColors()) ? $hex : null);
                                }
                            }),
                        Select::make('preset_color')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.preset_color'))
                            ->placeholder(__('filament-dynamic-theme::dynamic-theme.fields.preset_color_placeholder'))
                            ->options(ThemePaletteService::presetColors())
                            ->native(false)
                            ->live()
                            ->dehydrated(false)
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (ThemePaletteService::isValidHex($state)) {
                                    $hex = ThemePaletteService::normalizeHex($state);
                                    $set('primary_color', $hex);
                                    $set('primary_color_hex', $hex);
                                }
                            }),
                        Select::make('gray_palette')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.gray_palette'))
                            ->options(ThemePaletteService::grayPaletteOptions())
                            ->native(false)
                            ->required(),
                    ])
                    ->columns(2),

                Section::make(__('filament-dynamic-theme::dynamic-theme.sections.preview'))
                    ->description(__('filament-dynamic-theme::dynamic-theme.sections.preview_description'))
                    ->icon(Heroicon::OutlinedEye)
                    ->schema([
                        View::make('filament-dynamic-theme::components.theme-live-preview')
                            ->viewData(function (Get $get): array {
                                $hex = ThemePaletteService::isValidHex($get('primary_color_hex'))
                                    ? ThemePaletteService::normalizeHex($get('primary_color_hex'))
                                    : ThemePaletteService::normalizeHex($get('primary_color'));

                                return [
                                    'primaryColor' => $hex,
                                    'palette' => ThemePaletteService::generatePrimaryPalette($hex),
                                    'contrastText' => ThemePaletteService::contrastingTextHex($hex),
                                    'fontFamily' => (string) ($get('font_family') ?: 'Cairo'),
                                    'density' => (string) ($get('density') ?: 'comfortable'),
                                    'buttonRadius' => (string) ($get('button_radius') ?: 'pill'),
                                    'themeMode' => (string) ($get('default_theme_mode') ?: 'system'),
                                ];
                            }),
                    ]),

                Section::make(__('filament-dynamic-theme::dynamic-theme.sections.layout'))
                    ->description(__('filament-dynamic-theme::dynamic-theme.sections.layout_description'))
                    ->icon(Heroicon::OutlinedAdjustmentsHorizontal)
                    ->schema([
                        Select::make('default_theme_mode')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.default_theme_mode'))
                            ->options(ThemePaletteService::themeModeOptions())
                            ->native(false)
                            ->required(),
                        Select::make('font_family')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.font_family'))
                            ->options(ThemePaletteService::fontOptionsGrouped())
                            ->searchable()
                            ->native(false)
                            ->required(),
                        Select::make('density')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.density'))
                            ->options(ThemePaletteService::densityOptions())
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                $set('compact_mode', in_array($state, ['compact', 'ultra_compact'], true));
                            })
                            ->required(),
                        Select::make('button_radius')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.button_radius'))
                            ->options(ThemePaletteService::buttonRadiusOptions())
                            ->native(false)
                            ->live()
                            ->required(),
                        Toggle::make('sidebar_icon_coloring')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_icon_coloring'))
                            ->helperText(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_icon_coloring_help'))
                            ->inline(false)
                            ->live(),
                        Select::make('sidebar_icon_color_mode')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_icon_color_mode'))
                            ->options(ThemePaletteService::sidebarIconColorModeOptions())
                            ->native(false)
                            ->live()
                            ->disabled(fn (Get $get): bool => ! (bool) $get('sidebar_icon_coloring')),
                        ColorPicker::make('sidebar_icon_color')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_icon_color'))
                            ->hex()
                            ->live()
                            ->visible(fn (Get $get): bool => (bool) $get('sidebar_icon_coloring') && $get('sidebar_icon_color_mode') === 'custom')
                            ->columnSpanFull(),
                        Toggle::make('sidebar_item_rounded')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_item_rounded'))
                            ->helperText(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_item_rounded_help'))
                            ->inline(false)
                            ->live(),
                        Select::make('sidebar_item_radius')
                            ->label(__('filament-dynamic-theme::dynamic-theme.fields.sidebar_item_radius'))
                            ->options(ThemePaletteService::sidebarItemRadiusOptions())
                            ->native(false)
                            ->disabled(fn (Get $get): bool => ! (bool) $get('sidebar_item_rounded'))
                            ->required(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(static::canAccess(), 403);

        $state = $this->form->getState();

        $rawHex = ThemePaletteService::isValidHex($state['primary_color_hex'] ?? null)
            ? $state['primary_color_hex']
            : ($state['primary_color'] ?? null);

        if (! ThemePaletteService::isValidHex($rawHex)) {
            $this->addError('data.primary_color_hex', __('filament-dynamic-theme::dynamic-theme.validation.invalid_hex'));

            return;
        }

        $hex = ThemePaletteService::normalizeHex($rawHex);
        $defaults = ThemeSetting::defaults();

        $iconColoring = (bool) ($state['sidebar_icon_coloring'] ?? false);
        $iconColorMode = (string) ($state['sidebar_icon_color_mode'] ?? 'auto');
        $rawIconColor = $state['sidebar_icon_color'] ?? null;
        $resolvedIconColor = ($iconColoring && $iconColorMode === 'custom' && ThemePaletteService::isValidHex($rawIconColor))
            ? ThemePaletteService::normalizeHex($rawIconColor)
            : null;

        $scopeUserId = ThemeSetting::activeScopeUserId();

        $record = $scopeUserId !== null
            ? (ThemeSetting::query()->where('user_id', $scopeUserId)->first() ?? new ThemeSetting(['user_id' => $scopeUserId]))
            : (ThemeSetting::query()->whereNull('user_id')->first() ?? new ThemeSetting(['user_id' => null]));

        $record->fill([
            'user_id' => $scopeUserId,
            'is_active' => true,
            'theme_preset' => array_key_exists((string) ($state['theme_preset'] ?? ''), ThemePaletteService::themePresetOptions())
                ? (string) $state['theme_preset']
                : $defaults['theme_preset'],
            'primary_color' => $hex,
            'gray_palette' => array_key_exists((string) ($state['gray_palette'] ?? ''), ThemePaletteService::grayPaletteOptions())
                ? (string) $state['gray_palette']
                : $defaults['gray_palette'],
            'default_theme_mode' => array_key_exists((string) ($state['default_theme_mode'] ?? ''), ThemePaletteService::themeModeOptions())
                ? (string) $state['default_theme_mode']
                : $defaults['default_theme_mode'],
            'font_family' => array_key_exists((string) ($state['font_family'] ?? ''), ThemePaletteService::fontOptions())
                ? (string) $state['font_family']
                : $defaults['font_family'],
            'density' => array_key_exists((string) ($state['density'] ?? ''), ThemePaletteService::densityOptions())
                ? (string) $state['density']
                : $defaults['density'],
            'button_radius' => array_key_exists((string) ($state['button_radius'] ?? ''), ThemePaletteService::buttonRadiusOptions())
                ? (string) $state['button_radius']
                : $defaults['button_radius'],
            'sidebar_icon_coloring' => $iconColoring,
            'sidebar_icon_color' => $resolvedIconColor,
            'sidebar_item_rounded' => (bool) ($state['sidebar_item_rounded'] ?? true),
            'sidebar_item_radius' => array_key_exists((string) ($state['sidebar_item_radius'] ?? ''), ThemePaletteService::sidebarItemRadiusOptions())
                ? (string) $state['sidebar_item_radius']
                : $defaults['sidebar_item_radius'],
            'updated_by_id' => Filament::auth()->id(),
        ])->save();

        ThemeSetting::clearCache($scopeUserId);

        Notification::make()
            ->title(__('filament-dynamic-theme::dynamic-theme.notifications.saved'))
            ->success()
            ->send();

        $this->redirect(static::getUrl(), navigate: false);
    }

    public function restoreDefaults(): void
    {
        abort_unless(static::canAccess(), 403);

        $defaults = ThemeSetting::defaults();
        $scopeUserId = ThemeSetting::activeScopeUserId();

        $record = $scopeUserId !== null
            ? (ThemeSetting::query()->where('user_id', $scopeUserId)->first() ?? new ThemeSetting(['user_id' => $scopeUserId]))
            : (ThemeSetting::query()->whereNull('user_id')->first() ?? new ThemeSetting(['user_id' => null]));

        $record->fill([
            ...$defaults,
            'theme_preset' => ThemePaletteService::SYSTEM_DEFAULT_PRESET,
            'is_active' => false,
            'user_id' => $scopeUserId,
            'updated_by_id' => Filament::auth()->id(),
        ])->save();

        ThemeSetting::clearCache($scopeUserId);

        Notification::make()
            ->title(__('filament-dynamic-theme::dynamic-theme.notifications.restored'))
            ->success()
            ->send();

        $this->redirect(static::getUrl(), navigate: false);
    }

    public function exportJson(): StreamedResponse
    {
        abort_unless(static::canAccess(), 403);

        $payload = json_encode(ThemeSetting::resolved(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return response()->streamDownload(
            static function () use ($payload): void {
                echo $payload;
            },
            'filament-dynamic-theme-settings.json',
            ['Content-Type' => 'application/json'],
        );
    }

    public function importJson(string $rawJson): void
    {
        abort_unless(static::canAccess(), 403);

        $decoded = json_decode($rawJson, true);
        if (! is_array($decoded)) {
            Notification::make()
                ->title(__('filament-dynamic-theme::dynamic-theme.validation.invalid_json'))
                ->danger()
                ->send();

            return;
        }

        $defaults = ThemeSetting::defaults();
        $scopeUserId = ThemeSetting::activeScopeUserId();
        $hex = ThemePaletteService::isValidHex($decoded['primary_color'] ?? null)
            ? ThemePaletteService::normalizeHex($decoded['primary_color'])
            : $defaults['primary_color'];

        $iconColor = ThemePaletteService::isValidHex($decoded['sidebar_icon_color'] ?? null)
            ? ThemePaletteService::normalizeHex($decoded['sidebar_icon_color'])
            : null;

        $record = $scopeUserId !== null
            ? (ThemeSetting::query()->where('user_id', $scopeUserId)->first() ?? new ThemeSetting(['user_id' => $scopeUserId]))
            : (ThemeSetting::query()->whereNull('user_id')->first() ?? new ThemeSetting(['user_id' => null]));

        $record->fill([
            'user_id' => $scopeUserId,
            'is_active' => true,
            'theme_preset' => array_key_exists((string) ($decoded['theme_preset'] ?? ''), ThemePaletteService::themePresetOptions())
                ? (string) $decoded['theme_preset']
                : $defaults['theme_preset'],
            'primary_color' => $hex,
            'gray_palette' => array_key_exists((string) ($decoded['gray_palette'] ?? ''), ThemePaletteService::grayPaletteOptions())
                ? (string) $decoded['gray_palette']
                : $defaults['gray_palette'],
            'default_theme_mode' => array_key_exists((string) ($decoded['default_theme_mode'] ?? ''), ThemePaletteService::themeModeOptions())
                ? (string) $decoded['default_theme_mode']
                : $defaults['default_theme_mode'],
            'font_family' => array_key_exists((string) ($decoded['font_family'] ?? ''), ThemePaletteService::fontOptions())
                ? (string) $decoded['font_family']
                : $defaults['font_family'],
            'density' => array_key_exists((string) ($decoded['density'] ?? ''), ThemePaletteService::densityOptions())
                ? (string) $decoded['density']
                : $defaults['density'],
            'button_radius' => array_key_exists((string) ($decoded['button_radius'] ?? ''), ThemePaletteService::buttonRadiusOptions())
                ? (string) $decoded['button_radius']
                : $defaults['button_radius'],
            'sidebar_icon_coloring' => (bool) ($decoded['sidebar_icon_coloring'] ?? false),
            'sidebar_icon_color' => $iconColor,
            'sidebar_item_rounded' => (bool) ($decoded['sidebar_item_rounded'] ?? true),
            'sidebar_item_radius' => array_key_exists((string) ($decoded['sidebar_item_radius'] ?? ''), ThemePaletteService::sidebarItemRadiusOptions())
                ? (string) $decoded['sidebar_item_radius']
                : $defaults['sidebar_item_radius'],
            'updated_by_id' => Filament::auth()->id(),
        ])->save();

        ThemeSetting::clearCache($scopeUserId);

        Notification::make()
            ->title(__('filament-dynamic-theme::dynamic-theme.notifications.imported'))
            ->success()
            ->send();

        $this->redirect(static::getUrl(), navigate: false);
    }
}
