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

    <title>@stack('title', 'Platform') — HavenOS Platform</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Platform sidebar is always dark — distinct from tenant layer --}}
    <style>
        :root {
            --color-sidebar-bg:     var(--color-platform-sidebar-bg);
            --color-sidebar-text:   var(--color-platform-sidebar-text);
            --color-sidebar-active: var(--color-platform-sidebar-active);
            --color-sidebar-hover:  var(--color-platform-sidebar-hover);
        }
    </style>

    @livewireStyles
    @stack('styles')
</head>

{{-- sidebarOpen controls desktop collapse, mobileNavOpen controls mobile drawer --}}
<body class="h-full antialiased" x-data="{ sidebarOpen: true, mobileNavOpen: false }">

    {{-- ------------------------------------------------------------------ --}}
    {{-- DESKTOP SIDEBAR — hidden below lg                                   --}}
    {{-- ------------------------------------------------------------------ --}}
    <aside
        class="sidebar hidden lg:flex"
        :class="{ 'collapsed': !sidebarOpen }"
        aria-label="Platform navigation"
    >
        <div class="flex items-center gap-3 px-4 py-5 border-b border-white/10 flex-shrink-0">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="flex-shrink-0">
                <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-sidebar-active)" fill-opacity="0.9"/>
                <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-sidebar-bg)"/>
                <circle cx="14" cy="14" r="3" fill="var(--color-sidebar-active)"/>
            </svg>
            <div class="overflow-hidden transition-all duration-300" :class="sidebarOpen ? 'w-auto opacity-100' : 'w-0 opacity-0'">
                <span class="font-heading font-semibold text-white text-base tracking-tight leading-none">HavenOS</span>
                <span class="block mt-0.5" style="color: var(--color-sidebar-text); font-size: 10px; letter-spacing: 0.1em; text-transform: uppercase;">Platform</span>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-2" aria-label="Main platform navigation">
            <livewire:platform.navigation />
        </nav>

        <div class="flex-shrink-0 border-t border-white/10 p-2">
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="sidebar-item w-full"
                :class="sidebarOpen ? 'justify-start' : 'justify-center'"
                :title="sidebarOpen ? 'Collapse sidebar' : 'Expand sidebar'"
                aria-label="Toggle sidebar"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline x-show="sidebarOpen"  points="15 18 9 12 15 6"/>
                    <polyline x-show="!sidebarOpen" points="9 18 15 12 9 6"/>
                </svg>
                <span class="overflow-hidden transition-all duration-300" :class="sidebarOpen ? 'w-auto opacity-100' : 'w-0 opacity-0'">
                    Collapse
                </span>
            </button>
        </div>
    </aside>

    {{-- ------------------------------------------------------------------ --}}
    {{-- DESKTOP MAIN CONTENT — hidden below lg                              --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="main-content hidden lg:block" :class="{ 'sidebar-collapsed': !sidebarOpen }">

        <header class="topbar" role="banner">
            <div class="flex-1">@stack('page-title')</div>

            <div class="flex items-center gap-2 ml-auto">
                <button onclick="toggleDarkMode()" class="btn-icon" aria-label="Toggle dark mode" title="Toggle dark mode">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="5"/>
                        <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                        <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                    </svg>
                </button>

                <button class="btn-icon relative" aria-label="Notifications">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                </button>

                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="avatar avatar-md cursor-pointer" aria-label="User menu" :aria-expanded="open">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'P', 0, 2)) }}
                    </button>
                    <div
                        x-show="open"
                        x-cloak
                        @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute right-0 top-full mt-2 card card-sm z-50"
                        style="min-width: 180px;"
                        role="menu"
                    >
                        <p class="text-small font-medium px-3 py-2 truncate" style="color: var(--color-text-primary);">{{ auth()->user()?->name }}</p>
                        <p class="px-3 pb-2 truncate" style="color: var(--color-text-muted); font-size: 12px;">{{ auth()->user()?->email }}</p>
                        <hr class="divider" style="margin: 4px 0;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-ghost btn-sm w-full justify-start text-left" style="color: var(--color-danger);">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="page" role="main" id="main-content">
            @if (session('success'))
                <div class="alert alert-success mb-6" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span style="color: var(--color-text-primary);">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-6" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="flex-shrink-0 mt-0.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span style="color: var(--color-text-primary);">{{ session('error') }}</span>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>

    {{-- ------------------------------------------------------------------ --}}
    {{-- MOBILE LAYOUT — shown below lg only                                 --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="lg:hidden">

        {{-- Mobile top bar --}}
        <header
            class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-4"
            style="height: 56px; background-color: var(--color-platform-sidebar-bg); border-bottom: 1px solid rgba(255,255,255,0.08);"
            role="banner"
        >
            <div class="flex items-center gap-2">
                <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                    <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-sidebar-active)" fill-opacity="0.9"/>
                    <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-platform-sidebar-bg)"/>
                    <circle cx="14" cy="14" r="3" fill="var(--color-sidebar-active)"/>
                </svg>
                <div>
                    <span class="font-heading font-semibold text-white" style="font-size: 14px; line-height: 1;">HavenOS</span>
                    <span class="block" style="color: rgba(255,255,255,0.4); font-size: 9px; letter-spacing: 0.1em; text-transform: uppercase; line-height: 1; margin-top: 2px;">Platform</span>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button
    onclick="toggleDarkMode()"
    aria-label="Toggle dark mode"
    style="
        background: transparent;
        border: none;
        cursor: pointer;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.6);
        border-radius: 6px;
    "
>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="5"/>
        <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
    </svg>
</button>

{{-- Hamburger in mobile bar --}}
<button
    @click="mobileNavOpen = true"
    aria-label="Open navigation menu"
    :aria-expanded="mobileNavOpen"
    style="
        background: transparent;
        border: none;
        cursor: pointer;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.8);
        border-radius: 6px;
    "
>
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
        <line x1="3" y1="6"  x2="21" y2="6"/>
        <line x1="3" y1="12" x2="21" y2="12"/>
        <line x1="3" y1="18" x2="21" y2="18"/>
    </svg>
</button>
            </div>
        </header>

        {{-- Overlay behind drawer --}}
        <div
            x-show="mobileNavOpen"
            x-cloak
            @click="mobileNavOpen = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40"
            style="background: rgba(0,0,0,0.55);"
            aria-hidden="true"
        ></div>

        {{-- Mobile nav drawer --}}
        <div
            x-show="mobileNavOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-250"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed top-0 left-0 bottom-0 z-50 flex flex-col"
            style="width: 260px; background-color: var(--color-platform-sidebar-bg);"
            role="dialog"
            aria-modal="true"
            aria-label="Platform navigation"
        >
            {{-- Drawer header --}}
            <div class="flex items-center justify-between px-4 py-4 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-2">
                    <svg width="22" height="22" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path d="M14 2L26 8V20L14 26L2 20V8L14 2Z" fill="var(--color-sidebar-active)" fill-opacity="0.9"/>
                        <path d="M14 6L22 10V18L14 22L6 18V10L14 6Z" fill="var(--color-platform-sidebar-bg)"/>
                        <circle cx="14" cy="14" r="3" fill="var(--color-sidebar-active)"/>
                    </svg>
                    <div>
                        <span class="font-heading font-semibold text-white" style="font-size: 14px;">HavenOS</span>
                        <span class="block" style="color: rgba(255,255,255,0.4); font-size: 9px; letter-spacing: 0.1em; text-transform: uppercase; line-height: 1; margin-top: 2px;">Platform</span>
                    </div>
                </div>
                <button @click="mobileNavOpen = false" class="btn-icon" style="color: rgba(255,255,255,0.6);" aria-label="Close navigation">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            {{-- Nav inside drawer --}}
            <nav class="flex-1 overflow-y-auto py-4 px-2" aria-label="Mobile platform navigation">
                <livewire:platform.navigation />
            </nav>

            {{-- User + sign out at drawer bottom --}}
            <div class="flex-shrink-0 border-t border-white/10 px-4 py-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="avatar avatar-sm flex-shrink-0" style="background: rgba(255,255,255,0.15); color: white; font-size: 11px;">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'P', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium truncate" style="color: #ffffff; font-size: 13px; line-height: 1.3;">{{ auth()->user()?->name }}</p>
                        <p class="truncate" style="color: rgba(255,255,255,0.4); font-size: 11px;">{{ auth()->user()?->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-sm w-full justify-start" style="background: transparent; border: none; color: rgba(255,255,255,0.5); font-size: 13px; cursor: pointer; display: flex; align-items: center; padding: 8px 0;">
                        Sign out
                    </button>
                </form>
            </div>
        </div>

        {{-- Mobile page content --}}
        <main class="page" style="padding-top: calc(56px + 24px);" role="main">
            @if (session('success'))
                <div class="alert alert-success mb-6" role="alert">
                    <span style="color: var(--color-text-primary);">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mb-6" role="alert">
                    <span style="color: var(--color-text-primary);">{{ session('error') }}</span>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>