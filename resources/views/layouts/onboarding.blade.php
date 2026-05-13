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

    <title>@stack('title', 'Setup') — HavenOS</title>

    {{-- Inject tenant font if set --}}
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

    {{-- Inject tenant theme if available --}}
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
</head>

<body class="h-full antialiased" style="background: var(--color-background);">

    {{-- Minimal top bar --}}
    <header style="
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 40;
        height: 56px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 24px;
        background: var(--color-surface);
        border-bottom: 1px solid var(--color-border);
    ">
        {{-- Logo + church name --}}
        <div style="display: flex; align-items: center; gap: 10px;">
            <svg width="24" height="24" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-primary)" fill-opacity="0.9"/>
                <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-background)"/>
                <circle cx="14" cy="14" r="3" fill="var(--color-primary)"/>
            </svg>
            <span style="font-family: var(--font-heading); font-size: 15px; font-weight: 600; color: var(--color-text-primary);">HavenOS</span>
        </div>

        {{-- Dark mode + sign out --}}
        <div style="display: flex; align-items: center; gap: 8px;">
            <button onclick="toggleDarkMode()" class="btn-icon" aria-label="Toggle dark mode">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm" style="font-size: 12px; height: 30px;">
                    Sign out
                </button>
            </form>
        </div>
    </header>

    {{-- Main content — centered, padded below topbar --}}
    <main style="padding-top: 56px; min-height: 100vh;" role="main">
        {{ $slot }}
    </main>

    @livewireScripts
    @stack('scripts')
</body>
</html>