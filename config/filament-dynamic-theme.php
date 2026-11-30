<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Database Table Name
    |--------------------------------------------------------------------------
    */
    'table_name' => 'theme_settings',

    /*
    |--------------------------------------------------------------------------
    | Cache Key & TTL (in seconds)
    |--------------------------------------------------------------------------
    */
    'cache_key' => 'filament_dynamic_theme:settings:v2',
    'cache_ttl' => 600,

    /*
    |--------------------------------------------------------------------------
    | Default Theme Settings (used when DB table is empty or not yet migrated)
    |--------------------------------------------------------------------------
    */
    'defaults' => [
        'theme_preset' => 'warm_sand',
        'primary_color' => '#3B7A62',
        'gray_palette' => 'stone',
        'default_theme_mode' => 'system',
        'font_family' => 'Cairo',
        'density' => 'comfortable',
        'button_radius' => 'pill',
        'sidebar_icon_coloring' => false,
        'sidebar_icon_color' => null,
        'sidebar_item_rounded' => true,
        'sidebar_item_radius' => 'pill',
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation & Authorization Defaults
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'group' => null,
        'label' => null,
        'sort' => 15,
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme Scope: Global vs Per-User
    |--------------------------------------------------------------------------
    | When false (default), a single global theme applies to the whole panel.
    | When true, each authenticated user can customize and save their own theme.
    */
    'per_user' => false,

    /*
    |--------------------------------------------------------------------------
    | Authorization
    |--------------------------------------------------------------------------
    | Set a permission name (e.g. 'View:ThemeSettingsPage' for Filament Shield)
    | or leave null to control access via FilamentDynamicThemePlugin::canAccess().
    */
    'authorization' => [
        'permission' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional Features
    |--------------------------------------------------------------------------
    */
    'features' => [
        'export_import' => true,
    ],
];
