<?php

namespace MajidShafik\FilamentDynamicTheme\Services;

use Illuminate\Support\HtmlString;
use MajidShafik\FilamentDynamicTheme\Models\ThemeSetting;

class ThemeRuntimeRenderer
{
    /**
     * @param  array<string, mixed>  $settings
     */
    public static function isCustomPresetActive(array $settings): bool
    {
        return (bool) ($settings['is_active'] ?? true)
            && ($settings['theme_preset'] ?? null) !== ThemePaletteService::SYSTEM_DEFAULT_PRESET;
    }

    public static function render(bool $includeInitializer): HtmlString
    {
        $settings = ThemeSetting::resolved();
        $isActive = (bool) ($settings['is_active'] ?? true);
        $isCustomPreset = self::isCustomPresetActive($settings);
        $density = (string) $settings['density'];
        $isCompactDensity = $isActive && in_array($density, ['compact', 'ultra_compact'], true);
        $iconColoring = $isActive && (bool) $settings['sidebar_icon_coloring'];
        $iconColor = $iconColoring ? $settings['sidebar_icon_color'] : null;

        $payload = self::buildPayload($settings, $isCustomPreset, $isCompactDensity, $iconColoring, $iconColor);
        $jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if (! $includeInitializer) {
            return new HtmlString("<script>window.__wfmsTheme = {$jsonPayload}; window.__wfmsApplyTheme && window.__wfmsApplyTheme();</script>");
        }

        $inlineStyle = $isCustomPreset
            ? ''
            : self::renderDefaultDensityStyle($isCompactDensity, $iconColoring);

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

    /**
     * @param  array<string, mixed>  $settings
     * @return array<string, mixed>
     */
    protected static function buildPayload(
        array $settings,
        bool $isCustomPreset,
        bool $isCompactDensity,
        bool $iconColoring,
        ?string $iconColor,
    ): array {
        if ($isCustomPreset) {
            return [
                'active' => true,
                'preset' => (string) $settings['theme_preset'],
                'density' => (string) $settings['density'],
                'btnRadius' => (string) $settings['button_radius'],
                'iconColoring' => $iconColoring,
                'navRadius' => (string) ($settings['sidebar_item_rounded'] ? $settings['sidebar_item_radius'] : 'none'),
                'iconColor' => $iconColor,
            ];
        }

        return [
            'active' => false,
            'density' => $isCompactDensity ? (string) $settings['density'] : null,
            'iconColoring' => $iconColoring,
            'iconColor' => $iconColor,
        ];
    }

    protected static function renderDefaultDensityStyle(bool $isCompactDensity, bool $iconColoring): string
    {
        if (! $isCompactDensity && ! $iconColoring) {
            return '';
        }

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

        return "<style id=\"wfms-default-density-style\">\n{$css}\n</style>\n";
    }
}
