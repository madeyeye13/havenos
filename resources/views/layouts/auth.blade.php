<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-theme=""
    class="h-full"
>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@stack('title', 'Sign in') — HavenOS</title>

    {{-- Inject tenant font if we are on a tenant auth page --}}
    @if (!empty($tenantTheme['google_fonts_url']))
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="{{ $tenantTheme['google_fonts_url'] }}" rel="stylesheet" />
    @else
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Inject tenant theme tokens if on tenant login --}}
    @if (!empty($tenantTheme['tokens']))
        <style>
            :root {
                @foreach ($tenantTheme['tokens'] as $token => $values)
                --{{ $token }}: {{ $values['light'] }};
                @endforeach
                --font-heading: {{ $tenantTheme['heading_stack'] ?? "'Plus Jakarta Sans', sans-serif" }};
                --font-body:    {{ $tenantTheme['body_stack'] ?? "'Inter', sans-serif" }};
            }

            @media (prefers-color-scheme: dark) {
                :root:not([data-theme="light"]) {
                    @foreach ($tenantTheme['tokens'] as $token => $values)
                    --{{ $token }}: {{ $values['dark'] }};
                    @endforeach
                }
            }

            :root[data-theme="dark"] {
                @foreach ($tenantTheme['tokens'] as $token => $values)
                --{{ $token }}: {{ $values['dark'] }};
                @endforeach
            }
        </style>
    @endif

    @livewireStyles
    @stack('styles')
</head>

<body class="h-full antialiased">

    <div class="min-h-screen flex" style="background-color: var(--color-background);">

        {{-- ---------------------------------------------------------------- --}}
        {{-- LEFT PANEL — branding / illustration                             --}}
        {{-- Hidden on mobile, shown on md+                                   --}}
        {{-- ---------------------------------------------------------------- --}}
        <div
            class="hidden md:flex flex-col justify-between w-2/5 p-12"
            style="background-color: var(--color-sidebar-bg);"
        >
            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <svg width="32" height="32" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-sidebar-active)" fill-opacity="0.9"/>
                    <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-sidebar-bg)"/>
                    <circle cx="14" cy="14" r="3" fill="var(--color-sidebar-active)"/>
                </svg>
                <span class="font-heading font-semibold text-white text-lg tracking-tight">HavenOS</span>
            </div>

            {{-- Tagline --}}
            <div>
                <p class="font-heading font-semibold mb-4" style="
                    color: #ffffff;
                    font-size: 32px;
                    line-height: 42px;
                    letter-spacing: -0.02em;
                ">
                    Church management<br/>
                    built for the way<br/>
                    <span style="color: var(--color-sidebar-active);">you actually work.</span>
                </p>
                <p class="text-small" style="color: var(--color-sidebar-text); line-height: 1.7;">
                    Manage your branches, members, finances,<br/>
                    and follow-ups — all in one place.
                </p>
            </div>

            {{-- Bottom attribution --}}
            <p class="text-xs" style="color: var(--color-sidebar-text); opacity: 0.5;">
                © {{ date('Y') }} HavenOS. All rights reserved.
            </p>
        </div>

        {{-- ---------------------------------------------------------------- --}}
        {{-- RIGHT PANEL — auth form                                          --}}
        {{-- ---------------------------------------------------------------- --}}
        <div class="flex-1 flex flex-col justify-center items-center p-8">

            {{-- Mobile logo (only on small screens) --}}
            <div class="md:hidden mb-8 flex items-center gap-2">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-primary)" fill-opacity="0.9"/>
                    <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-background)"/>
                    <circle cx="14" cy="14" r="3" fill="var(--color-primary)"/>
                </svg>
                <span class="font-heading font-semibold text-base" style="color: var(--color-text-primary);">HavenOS</span>
            </div>

            {{-- Dark mode toggle --}}
            <div class="absolute top-4 right-4">
                <button onclick="toggleDarkMode()" class="btn-icon" aria-label="Toggle dark mode">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1"  x2="12" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22"  y1="4.22"  x2="5.64"  y2="5.64"/>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1"  y1="12" x2="3"  y2="12"/>
                        <line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22"  y1="19.78" x2="5.64"  y2="18.36"/>
                        <line x1="18.36" y1="5.64"  x2="19.78" y2="4.22"/>
                    </svg>
                </button>
            </div>

            {{-- Auth card --}}
            <div style="width: 100%; max-width: 400px;">
                {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>