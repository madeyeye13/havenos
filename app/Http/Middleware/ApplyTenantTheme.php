<?php

// app/Http/Middleware/ApplyTenantTheme.php
namespace App\Http\Middleware;

use App\Models\Platform\ThemeFont;
use App\Models\Platform\ThemePalette;
use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ApplyTenantTheme
{
    public function handle(Request $request, Closure $next): mixed
    {
        $tenant = TenantContext::get();

        if ($tenant) {
            // Cache key is scoped to the tenant — busted when they change their theme
            $cacheKey = "tenant_theme_{$tenant->id}";

            // In local dev we use the file cache driver — on production this will
            // automatically use Redis without any code change (just .env switch)
            $themeData = Cache::remember($cacheKey, now()->addHours(24), function () use ($tenant) {
                return $this->resolveTheme($tenant);
            });

            // Share resolved theme with all views for layout injection
            view()->share('tenantTheme', $themeData);
        }

        return $next($request);
    }

    private function resolveTheme($tenant): array
    {
        $tenantTheme = $tenant->theme()->with(['palette.tokens', 'font'])->first();

        // Fall back to platform defaults if the tenant has not set a theme yet
        if (! $tenantTheme) {
            $palette = ThemePalette::platformDefault();
            $font    = ThemeFont::platformDefault();
        } else {
            $palette = $tenantTheme->palette;
            $font    = $tenantTheme->font;
            $customAccent = $tenantTheme->custom_accent;
        }

        $tokens = $palette?->tokensAsMap() ?? [];

        // If tenant has a custom accent override on their plan, apply it
        if (! empty($customAccent)) {
            $tokens['color-primary']['light'] = $customAccent;
            $tokens['color-primary']['dark']  = $customAccent;
        }

        return [
            'tokens'          => $tokens,
            'google_fonts_url' => $font?->google_fonts_url,
            'heading_stack'   => $font?->heading_stack ?? "'Plus Jakarta Sans', sans-serif",
            'body_stack'      => $font?->body_stack    ?? "'Inter', sans-serif",
        ];
    }
}