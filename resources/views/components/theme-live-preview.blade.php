@php
    use MajidShafik\FilamentDynamicTheme\Services\ThemePaletteService;

    /** @var array<int, string> $palette */
    $vars = collect($palette)
        ->map(fn (string $value, int|string $shade): string => "--preview-p-{$shade}: {$value};")
        ->implode(' ');
    $btnRadiusCss = ThemePaletteService::resolveButtonRadiusCss($buttonRadius ?? 'pill');
@endphp

<div
    class="wfms-preview-card"
    style="{{ $vars }} --preview-contrast: {{ $contrastText }}; font-family: '{{ $fontFamily }}', sans-serif;"
>
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
        <div>
            <div style="font-weight: 700; font-size: 0.95rem;">
                {{ __('filament-dynamic-theme::dynamic-theme.preview.heading', ['color' => $primaryColor]) }}
            </div>
            <div style="font-size: 0.78rem; opacity: 0.75;">
                {{ __('filament-dynamic-theme::dynamic-theme.preview.meta', [
                    'font' => $fontFamily,
                    'density' => $density,
                    'mode' => $themeMode,
                ]) }}
            </div>
        </div>
        <span
            style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.25rem 0.7rem; border-radius: 9999px; font-size: 0.78rem; font-weight: 600; background-color: var(--preview-p-100); color: var(--preview-p-800); border: 1px solid var(--preview-p-300);"
        >
            ● {{ __('filament-dynamic-theme::dynamic-theme.preview.badge') }}
        </span>
    </div>

    <div class="wfms-preview-swatches" aria-label="Primary 50-950">
        @foreach ($palette as $shade => $oklch)
            <div
                class="wfms-preview-swatch"
                style="background-color: {{ $oklch }}; color: {{ (int) $shade >= 500 ? '#FFFFFF' : '#0F172A' }};"
                title="{{ $shade }}: {{ $oklch }}"
            >
                {{ $shade }}
            </div>
        @endforeach
    </div>

    <div class="wfms-preview-elements">
        <button
            type="button"
            style="background-color: var(--preview-p-600); color: var(--preview-contrast); padding: 0.5rem 1rem; border-radius: {{ $btnRadiusCss }}; font-size: 0.85rem; font-weight: 600; border: none; cursor: default;"
        >
            {{ __('filament-dynamic-theme::dynamic-theme.preview.primary_btn') }}
        </button>

        <button
            type="button"
            style="background-color: var(--preview-p-50); color: var(--preview-p-700); border: 1px solid var(--preview-p-300); padding: 0.5rem 1rem; border-radius: {{ $btnRadiusCss }}; font-size: 0.85rem; font-weight: 600; cursor: default;"
        >
            {{ __('filament-dynamic-theme::dynamic-theme.preview.secondary_btn') }}
        </button>

        <span
            style="padding: 0.45rem 0.85rem; border-radius: 0.5rem; border: 2px solid var(--preview-p-500); box-shadow: 0 0 0 3px color-mix(in oklch, var(--preview-p-500) 22%, transparent); font-size: 0.82rem;"
        >
            {{ __('filament-dynamic-theme::dynamic-theme.preview.focus_input') }}
        </span>

        <span style="color: var(--preview-p-600); font-weight: 600; font-size: 0.85rem; text-decoration: underline;">
            {{ __('filament-dynamic-theme::dynamic-theme.preview.link') }}
        </span>
    </div>
</div>
