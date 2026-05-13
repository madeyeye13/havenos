<?php

// database/seeders/ThemeSeeder.php
namespace Database\Seeders;

use App\Models\Platform\ThemeFont;
use App\Models\Platform\ThemePalette;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedFonts();
        $this->seedPalettes();
    }

    // -------------------------------------------------------------------------
    // Font pairings
    // -------------------------------------------------------------------------
    private function seedFonts(): void
    {
        $fonts = [
            [
                'name'              => 'Plus Jakarta Sans + Inter',
                'slug'              => 'jakarta-inter',
                'heading_font'      => 'Plus Jakarta Sans',
                'body_font'         => 'Inter',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Plus Jakarta Sans', sans-serif",
                'body_stack'        => "'Inter', sans-serif",
                'is_platform_default' => true,  // Haven's default
                'is_active'         => true,
            ],
            [
                'name'              => 'Satoshi + Public Sans',
                'slug'              => 'satoshi-public-sans',
                'heading_font'      => 'Satoshi',
                'body_font'         => 'Public Sans',
                // Satoshi is served via Fontshare — we handle this separately
                // For Google Fonts we use the closest available pairing
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Satoshi', 'Public Sans', sans-serif",
                'body_stack'        => "'Public Sans', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Geist + Inter',
                'slug'              => 'geist-inter',
                'heading_font'      => 'Geist',
                'body_font'         => 'Inter',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Geist', 'Inter', sans-serif",
                'body_stack'        => "'Inter', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Switzer + Figtree',
                'slug'              => 'switzer-figtree',
                'heading_font'      => 'Switzer',
                'body_font'         => 'Figtree',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Switzer', 'Figtree', sans-serif",
                'body_stack'        => "'Figtree', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Mona Sans + Lato',
                'slug'              => 'mona-lato',
                'heading_font'      => 'Mona Sans',
                'body_font'         => 'Lato',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&display=swap',
                'heading_stack'     => "'Mona Sans', 'Lato', sans-serif",
                'body_stack'        => "'Lato', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Space Grotesk + Open Sans',
                'slug'              => 'space-grotesk-open-sans',
                'heading_font'      => 'Space Grotesk',
                'body_font'         => 'Open Sans',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Space Grotesk', sans-serif",
                'body_stack'        => "'Open Sans', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Poppins + Open Sans',
                'slug'              => 'poppins-open-sans',
                'heading_font'      => 'Poppins',
                'body_font'         => 'Open Sans',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600&display=swap',
                'heading_stack'     => "'Poppins', sans-serif",
                'body_stack'        => "'Open Sans', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
            [
                'name'              => 'Della Respira + Lato',
                'slug'              => 'della-respira-lato',
                'heading_font'      => 'Della Respira',
                'body_font'         => 'Lato',
                'google_fonts_url'  => 'https://fonts.googleapis.com/css2?family=Della+Respira&family=Lato:wght@300;400;700&display=swap',
                'heading_stack'     => "'Della Respira', serif",
                'body_stack'        => "'Lato', sans-serif",
                'is_platform_default' => false,
                'is_active'         => true,
            ],
        ];

        foreach ($fonts as $font) {
            ThemeFont::firstOrCreate(['slug' => $font['slug']], $font);
        }
    }

    // -------------------------------------------------------------------------
    // Color palettes with full token sets
    // -------------------------------------------------------------------------
    private function seedPalettes(): void
    {
        $palettes = [

            // -----------------------------------------------------------------
            // COMBO 2 — Royal Blue + Cream + Aquamarine (Haven default)
            // -----------------------------------------------------------------
            [
                'meta' => [
                    'name'                => 'Royal Blue & Cream',
                    'slug'                => 'royal-blue-cream',
                    'description'         => 'Authoritative Royal Blue with warm Cream and fresh Aquamarine accents.',
                    'is_platform_default' => true,
                    'is_active'           => true,
                ],
                'tokens' => [
                    // Primary brand color and its shades
                    ['token' => 'color-primary',          'light_value' => '#014BAA', 'dark_value' => '#3a7bd5', 'label' => 'Primary',          'sort_order' => 1],
                    ['token' => 'color-primary-hover',    'light_value' => '#013d8a', 'dark_value' => '#5a95e5', 'label' => 'Primary hover',     'sort_order' => 2],
                    ['token' => 'color-primary-subtle',   'light_value' => '#e6eef9', 'dark_value' => '#0d2545', 'label' => 'Primary subtle',    'sort_order' => 3],

                    // Accent — Aquamarine
                    ['token' => 'color-accent',           'light_value' => '#9DFECB', 'dark_value' => '#9DFECB', 'label' => 'Accent',            'sort_order' => 4],
                    ['token' => 'color-accent-hover',     'light_value' => '#7de8b2', 'dark_value' => '#7de8b2', 'label' => 'Accent hover',      'sort_order' => 5],

                    // Page and surface backgrounds
                    ['token' => 'color-background',       'light_value' => '#F8F3F0', 'dark_value' => '#0f1623', 'label' => 'Background',        'sort_order' => 6],
                    ['token' => 'color-surface',          'light_value' => '#ffffff',  'dark_value' => '#1a2235', 'label' => 'Surface',           'sort_order' => 7],
                    ['token' => 'color-surface-raised',   'light_value' => '#f0ebe7',  'dark_value' => '#222d42', 'label' => 'Surface raised',    'sort_order' => 8],

                    // Text
                    ['token' => 'color-text-primary',     'light_value' => '#0d1b2e', 'dark_value' => '#eef2f8', 'label' => 'Text primary',      'sort_order' => 9],
                    ['token' => 'color-text-secondary',   'light_value' => '#4a5568', 'dark_value' => '#94a3b8', 'label' => 'Text secondary',    'sort_order' => 10],
                    ['token' => 'color-text-muted',       'light_value' => '#8896a8', 'dark_value' => '#64748b', 'label' => 'Text muted',        'sort_order' => 11],
                    ['token' => 'color-text-on-primary',  'light_value' => '#ffffff',  'dark_value' => '#ffffff',  'label' => 'Text on primary',  'sort_order' => 12],
                    ['token' => 'color-text-on-accent',   'light_value' => '#0d1b2e', 'dark_value' => '#0d1b2e', 'label' => 'Text on accent',    'sort_order' => 13],

                    // Borders
                    ['token' => 'color-border',           'light_value' => '#dde3ec', 'dark_value' => '#2a3750', 'label' => 'Border',            'sort_order' => 14],
                    ['token' => 'color-border-strong',    'light_value' => '#b8c4d6', 'dark_value' => '#3d5070', 'label' => 'Border strong',     'sort_order' => 15],

                    // Sidebar specific
                    ['token' => 'color-sidebar-bg',       'light_value' => '#014BAA', 'dark_value' => '#0d1e3d', 'label' => 'Sidebar bg',        'sort_order' => 16],
                    ['token' => 'color-sidebar-text',     'light_value' => '#c8ddf5', 'dark_value' => '#7fa8d4', 'label' => 'Sidebar text',      'sort_order' => 17],
                    ['token' => 'color-sidebar-active',   'light_value' => '#9DFECB', 'dark_value' => '#9DFECB', 'label' => 'Sidebar active',    'sort_order' => 18],
                    ['token' => 'color-sidebar-hover',    'light_value' => '#013d8a', 'dark_value' => '#162d54', 'label' => 'Sidebar hover',     'sort_order' => 19],

                    // Semantic states
                    ['token' => 'color-success',          'light_value' => '#16a34a', 'dark_value' => '#22c55e', 'label' => 'Success',           'sort_order' => 20],
                    ['token' => 'color-success-subtle',   'light_value' => '#dcfce7', 'dark_value' => '#052e16', 'label' => 'Success subtle',    'sort_order' => 21],
                    ['token' => 'color-warning',          'light_value' => '#d97706', 'dark_value' => '#f59e0b', 'label' => 'Warning',           'sort_order' => 22],
                    ['token' => 'color-warning-subtle',   'light_value' => '#fef3c7', 'dark_value' => '#2d1f00', 'label' => 'Warning subtle',    'sort_order' => 23],
                    ['token' => 'color-danger',           'light_value' => '#dc2626', 'dark_value' => '#ef4444', 'label' => 'Danger',            'sort_order' => 24],
                    ['token' => 'color-danger-subtle',    'light_value' => '#fee2e2', 'dark_value' => '#2d0a0a', 'label' => 'Danger subtle',     'sort_order' => 25],
                    ['token' => 'color-info',             'light_value' => '#0284c7', 'dark_value' => '#38bdf8', 'label' => 'Info',              'sort_order' => 26],
                    ['token' => 'color-info-subtle',      'light_value' => '#e0f2fe', 'dark_value' => '#082d45', 'label' => 'Info subtle',       'sort_order' => 27],
                ],
            ],

            // -----------------------------------------------------------------
            // COMBO 1 — Sunburst Yellow + Obsidian Purple
            // -----------------------------------------------------------------
            [
                'meta' => [
                    'name'                => 'Sunburst & Obsidian',
                    'slug'                => 'sunburst-obsidian',
                    'description'         => 'Bold Sunburst Yellow energy against deep Obsidian Purple depth.',
                    'is_platform_default' => false,
                    'is_active'           => true,
                ],
                'tokens' => [
                    ['token' => 'color-primary',          'light_value' => '#3c1950', 'dark_value' => '#7b3fa0', 'label' => 'Primary',          'sort_order' => 1],
                    ['token' => 'color-primary-hover',    'light_value' => '#2e1340', 'dark_value' => '#9155b8', 'label' => 'Primary hover',     'sort_order' => 2],
                    ['token' => 'color-primary-subtle',   'light_value' => '#f0e8f5', 'dark_value' => '#1e0d2b', 'label' => 'Primary subtle',    'sort_order' => 3],

                    ['token' => 'color-accent',           'light_value' => '#ffeb55', 'dark_value' => '#ffeb55', 'label' => 'Accent',            'sort_order' => 4],
                    ['token' => 'color-accent-hover',     'light_value' => '#f0d930', 'dark_value' => '#f0d930', 'label' => 'Accent hover',      'sort_order' => 5],

                    ['token' => 'color-background',       'light_value' => '#faf8fc', 'dark_value' => '#100818', 'label' => 'Background',        'sort_order' => 6],
                    ['token' => 'color-surface',          'light_value' => '#ffffff',  'dark_value' => '#1c1028', 'label' => 'Surface',           'sort_order' => 7],
                    ['token' => 'color-surface-raised',   'light_value' => '#f3eef8', 'dark_value' => '#261838', 'label' => 'Surface raised',    'sort_order' => 8],

                    ['token' => 'color-text-primary',     'light_value' => '#1a0c24', 'dark_value' => '#f0eaf5', 'label' => 'Text primary',      'sort_order' => 9],
                    ['token' => 'color-text-secondary',   'light_value' => '#5a4468', 'dark_value' => '#a889be', 'label' => 'Text secondary',    'sort_order' => 10],
                    ['token' => 'color-text-muted',       'light_value' => '#9b82ae', 'dark_value' => '#6b5480', 'label' => 'Text muted',        'sort_order' => 11],
                    ['token' => 'color-text-on-primary',  'light_value' => '#ffffff',  'dark_value' => '#ffffff',  'label' => 'Text on primary',  'sort_order' => 12],
                    ['token' => 'color-text-on-accent',   'light_value' => '#1a0c24', 'dark_value' => '#1a0c24', 'label' => 'Text on accent',    'sort_order' => 13],

                    ['token' => 'color-border',           'light_value' => '#e4d8ee', 'dark_value' => '#2e1d42', 'label' => 'Border',            'sort_order' => 14],
                    ['token' => 'color-border-strong',    'light_value' => '#c9b0de', 'dark_value' => '#472a60', 'label' => 'Border strong',     'sort_order' => 15],

                    ['token' => 'color-sidebar-bg',       'light_value' => '#3c1950', 'dark_value' => '#100818', 'label' => 'Sidebar bg',        'sort_order' => 16],
                    ['token' => 'color-sidebar-text',     'light_value' => '#d4b8e8', 'dark_value' => '#9b78c0', 'label' => 'Sidebar text',      'sort_order' => 17],
                    ['token' => 'color-sidebar-active',   'light_value' => '#ffeb55', 'dark_value' => '#ffeb55', 'label' => 'Sidebar active',    'sort_order' => 18],
                    ['token' => 'color-sidebar-hover',    'light_value' => '#2e1340', 'dark_value' => '#1c1028', 'label' => 'Sidebar hover',     'sort_order' => 19],

                    ['token' => 'color-success',          'light_value' => '#16a34a', 'dark_value' => '#22c55e', 'label' => 'Success',           'sort_order' => 20],
                    ['token' => 'color-success-subtle',   'light_value' => '#dcfce7', 'dark_value' => '#052e16', 'label' => 'Success subtle',    'sort_order' => 21],
                    ['token' => 'color-warning',          'light_value' => '#d97706', 'dark_value' => '#f59e0b', 'label' => 'Warning',           'sort_order' => 22],
                    ['token' => 'color-warning-subtle',   'light_value' => '#fef3c7', 'dark_value' => '#2d1f00', 'label' => 'Warning subtle',    'sort_order' => 23],
                    ['token' => 'color-danger',           'light_value' => '#dc2626', 'dark_value' => '#ef4444', 'label' => 'Danger',            'sort_order' => 24],
                    ['token' => 'color-danger-subtle',    'light_value' => '#fee2e2', 'dark_value' => '#2d0a0a', 'label' => 'Danger subtle',     'sort_order' => 25],
                    ['token' => 'color-info',             'light_value' => '#0284c7', 'dark_value' => '#38bdf8', 'label' => 'Info',              'sort_order' => 26],
                    ['token' => 'color-info-subtle',      'light_value' => '#e0f2fe', 'dark_value' => '#082d45', 'label' => 'Info subtle',       'sort_order' => 27],
                ],
            ],

            // -----------------------------------------------------------------
            // COMBO 3 — Veronica Purple + Russian Violet
            // -----------------------------------------------------------------
            [
                'meta' => [
                    'name'                => 'Veronica & Russian Violet',
                    'slug'                => 'veronica-violet',
                    'description'         => 'Vivid Veronica Purple with deep Russian Violet depth.',
                    'is_platform_default' => false,
                    'is_active'           => true,
                ],
                'tokens' => [
                    ['token' => 'color-primary',          'light_value' => '#A040F4', 'dark_value' => '#b866f6', 'label' => 'Primary',          'sort_order' => 1],
                    ['token' => 'color-primary-hover',    'light_value' => '#8a30d4', 'dark_value' => '#c880f8', 'label' => 'Primary hover',     'sort_order' => 2],
                    ['token' => 'color-primary-subtle',   'light_value' => '#f5e8fe', 'dark_value' => '#1a052e', 'label' => 'Primary subtle',    'sort_order' => 3],

                    // Soft gold as accent — complements the purple beautifully
                    ['token' => 'color-accent',           'light_value' => '#f0c040', 'dark_value' => '#f0c040', 'label' => 'Accent',            'sort_order' => 4],
                    ['token' => 'color-accent-hover',     'light_value' => '#d4a820', 'dark_value' => '#d4a820', 'label' => 'Accent hover',      'sort_order' => 5],

                    // Background is off-white — pure white (#fff) not used per your instruction
                    ['token' => 'color-background',       'light_value' => '#faf7fe', 'dark_value' => '#0d0618', 'label' => 'Background',        'sort_order' => 6],
                    ['token' => 'color-surface',          'light_value' => '#f5f0fd', 'dark_value' => '#180a28', 'label' => 'Surface',           'sort_order' => 7],
                    ['token' => 'color-surface-raised',   'light_value' => '#ede5fb', 'dark_value' => '#221038', 'label' => 'Surface raised',    'sort_order' => 8],

                    ['token' => 'color-text-primary',     'light_value' => '#1a0535', 'dark_value' => '#f0e8fe', 'label' => 'Text primary',      'sort_order' => 9],
                    ['token' => 'color-text-secondary',   'light_value' => '#6b4080', 'dark_value' => '#c090e0', 'label' => 'Text secondary',    'sort_order' => 10],
                    ['token' => 'color-text-muted',       'light_value' => '#a070be', 'dark_value' => '#7040a0', 'label' => 'Text muted',        'sort_order' => 11],
                    ['token' => 'color-text-on-primary',  'light_value' => '#ffffff',  'dark_value' => '#ffffff',  'label' => 'Text on primary',  'sort_order' => 12],
                    ['token' => 'color-text-on-accent',   'light_value' => '#1a0535', 'dark_value' => '#1a0535', 'label' => 'Text on accent',    'sort_order' => 13],

                    ['token' => 'color-border',           'light_value' => '#e0d0f5', 'dark_value' => '#2a1248', 'label' => 'Border',            'sort_order' => 14],
                    ['token' => 'color-border-strong',    'light_value' => '#c8a8e8', 'dark_value' => '#401868', 'label' => 'Border strong',     'sort_order' => 15],

                    ['token' => 'color-sidebar-bg',       'light_value' => '#260A3F', 'dark_value' => '#0d0618', 'label' => 'Sidebar bg',        'sort_order' => 16],
                    ['token' => 'color-sidebar-text',     'light_value' => '#c8a0e8', 'dark_value' => '#9060c0', 'label' => 'Sidebar text',      'sort_order' => 17],
                    ['token' => 'color-sidebar-active',   'light_value' => '#f0c040', 'dark_value' => '#f0c040', 'label' => 'Sidebar active',    'sort_order' => 18],
                    ['token' => 'color-sidebar-hover',    'light_value' => '#3d1560', 'dark_value' => '#180a28', 'label' => 'Sidebar hover',     'sort_order' => 19],

                    ['token' => 'color-success',          'light_value' => '#16a34a', 'dark_value' => '#22c55e', 'label' => 'Success',           'sort_order' => 20],
                    ['token' => 'color-success-subtle',   'light_value' => '#dcfce7', 'dark_value' => '#052e16', 'label' => 'Success subtle',    'sort_order' => 21],
                    ['token' => 'color-warning',          'light_value' => '#d97706', 'dark_value' => '#f59e0b', 'label' => 'Warning',           'sort_order' => 22],
                    ['token' => 'color-warning-subtle',   'light_value' => '#fef3c7', 'dark_value' => '#2d1f00', 'label' => 'Warning subtle',    'sort_order' => 23],
                    ['token' => 'color-danger',           'light_value' => '#dc2626', 'dark_value' => '#ef4444', 'label' => 'Danger',            'sort_order' => 24],
                    ['token' => 'color-danger-subtle',    'light_value' => '#fee2e2', 'dark_value' => '#2d0a0a', 'label' => 'Danger subtle',     'sort_order' => 25],
                    ['token' => 'color-info',             'light_value' => '#0284c7', 'dark_value' => '#38bdf8', 'label' => 'Info',              'sort_order' => 26],
                    ['token' => 'color-info-subtle',      'light_value' => '#e0f2fe', 'dark_value' => '#082d45', 'label' => 'Info subtle',       'sort_order' => 27],
                ],
            ],

            // -----------------------------------------------------------------
            // COMBO 4 — Burgundy + Ivory Cream
            // -----------------------------------------------------------------
            [
                'meta' => [
                    'name'                => 'Burgundy & Ivory',
                    'slug'                => 'burgundy-ivory',
                    'description'         => 'Classic Burgundy authority with warm Ivory Cream refinement.',
                    'is_platform_default' => false,
                    'is_active'           => true,
                ],
                'tokens' => [
                    ['token' => 'color-primary',          'light_value' => '#6D001A', 'dark_value' => '#a0204a', 'label' => 'Primary',          'sort_order' => 1],
                    ['token' => 'color-primary-hover',    'light_value' => '#550014', 'dark_value' => '#b8386a', 'label' => 'Primary hover',     'sort_order' => 2],
                    ['token' => 'color-primary-subtle',   'light_value' => '#fce8ed', 'dark_value' => '#2a0010', 'label' => 'Primary subtle',    'sort_order' => 3],

                    // Warm gold accent — complements burgundy with a heritage feel
                    ['token' => 'color-accent',           'light_value' => '#c8941a', 'dark_value' => '#e0aa30', 'label' => 'Accent',            'sort_order' => 4],
                    ['token' => 'color-accent-hover',     'light_value' => '#a87810', 'dark_value' => '#f0c040', 'label' => 'Accent hover',      'sort_order' => 5],

                    // Ivory — not pure white per your instruction
                    ['token' => 'color-background',       'light_value' => '#FFFCEF', 'dark_value' => '#150508', 'label' => 'Background',        'sort_order' => 6],
                    ['token' => 'color-surface',          'light_value' => '#fdf8e8', 'dark_value' => '#1e0a10', 'label' => 'Surface',           'sort_order' => 7],
                    ['token' => 'color-surface-raised',   'light_value' => '#f5f0d8', 'dark_value' => '#280d16', 'label' => 'Surface raised',    'sort_order' => 8],

                    // Jet black — not pure #000000 per your instruction
                    ['token' => 'color-text-primary',     'light_value' => '#1a0508', 'dark_value' => '#fdf4e8', 'label' => 'Text primary',      'sort_order' => 9],
                    ['token' => 'color-text-secondary',   'light_value' => '#5a2030', 'dark_value' => '#c08090', 'label' => 'Text secondary',    'sort_order' => 10],
                    ['token' => 'color-text-muted',       'light_value' => '#9a6070', 'dark_value' => '#704050', 'label' => 'Text muted',        'sort_order' => 11],
                    ['token' => 'color-text-on-primary',  'light_value' => '#FFFCEF', 'dark_value' => '#FFFCEF', 'label' => 'Text on primary',   'sort_order' => 12],
                    ['token' => 'color-text-on-accent',   'light_value' => '#1a0508', 'dark_value' => '#1a0508', 'label' => 'Text on accent',    'sort_order' => 13],

                    ['token' => 'color-border',           'light_value' => '#ecddc0', 'dark_value' => '#2e1018', 'label' => 'Border',            'sort_order' => 14],
                    ['token' => 'color-border-strong',    'light_value' => '#d4c090', 'dark_value' => '#451828', 'label' => 'Border strong',     'sort_order' => 15],

                    ['token' => 'color-sidebar-bg',       'light_value' => '#6D001A', 'dark_value' => '#150508', 'label' => 'Sidebar bg',        'sort_order' => 16],
                    ['token' => 'color-sidebar-text',     'light_value' => '#f0c8d0', 'dark_value' => '#a06070', 'label' => 'Sidebar text',      'sort_order' => 17],
                    ['token' => 'color-sidebar-active',   'light_value' => '#c8941a', 'dark_value' => '#e0aa30', 'label' => 'Sidebar active',    'sort_order' => 18],
                    ['token' => 'color-sidebar-hover',    'light_value' => '#550014', 'dark_value' => '#1e0a10', 'label' => 'Sidebar hover',     'sort_order' => 19],

                    ['token' => 'color-success',          'light_value' => '#16a34a', 'dark_value' => '#22c55e', 'label' => 'Success',           'sort_order' => 20],
                    ['token' => 'color-success-subtle',   'light_value' => '#dcfce7', 'dark_value' => '#052e16', 'label' => 'Success subtle',    'sort_order' => 21],
                    ['token' => 'color-warning',          'light_value' => '#d97706', 'dark_value' => '#f59e0b', 'label' => 'Warning',           'sort_order' => 22],
                    ['token' => 'color-warning-subtle',   'light_value' => '#fef3c7', 'dark_value' => '#2d1f00', 'label' => 'Warning subtle',    'sort_order' => 23],
                    ['token' => 'color-danger',           'light_value' => '#dc2626', 'dark_value' => '#ef4444', 'label' => 'Danger',            'sort_order' => 24],
                    ['token' => 'color-danger-subtle',    'light_value' => '#fee2e2', 'dark_value' => '#2d0a0a', 'label' => 'Danger subtle',     'sort_order' => 25],
                    ['token' => 'color-info',             'light_value' => '#0284c7', 'dark_value' => '#38bdf8', 'label' => 'Info',              'sort_order' => 26],
                    ['token' => 'color-info-subtle',      'light_value' => '#e0f2fe', 'dark_value' => '#082d45', 'label' => 'Info subtle',       'sort_order' => 27],
                ],
            ],
        ];

        foreach ($palettes as $palette) {
            $record = ThemePalette::firstOrCreate(
                ['slug' => $palette['meta']['slug']],
                $palette['meta']
            );

            foreach ($palette['tokens'] as $token) {
                $record->tokens()->updateOrCreate(
                    ['token' => $token['token']],
                    $token
                );
            }
        }
    }
}