{{--
    resources/views/livewire/tenant/navigation.blade.php

    Same Alpine pattern as platform navigation.
    openGroup initialised from server, managed locally by Alpine after that.
    x-cloak only on children containers — never on parent buttons or links.
--}}

{{-- Active branch context indicator --}}
@if ($this->activeBranch)
    <div
        x-show="sidebarOpen"
        x-cloak
        class="mx-2 mb-4 px-3 py-2"
        style="background: rgba(255,255,255,0.07); border-radius: 6px;"
    >
        <p style="color: var(--color-sidebar-text); font-size: 10px; text-transform: uppercase; letter-spacing: 0.08em;">
            Current branch
        </p>
        <p class="font-medium truncate" style="color: #ffffff; font-size: 13px; margin-top: 2px;">
            {{ $this->activeBranch }}
        </p>
    </div>
@endif

<nav
    aria-label="Church navigation"
    x-data="{ openGroup: '{{ $this->resolveActiveGroup() }}' }"
>
    @foreach ($this->navItems as $item)
        @php
            $hasChildren   = ! empty($item['children']);
            $isRouteActive = request()->routeIs($item['route'])
                || request()->routeIs($item['route'] . '.*');
        @endphp

        @if ($hasChildren)

            <div class="mb-0.5">
                <button
                    type="button"
                    @click="openGroup = (openGroup === '{{ $item['group'] }}') ? '' : '{{ $item['group'] }}'"
                    class="sidebar-item w-full"
                    :class="{ 'active': openGroup === '{{ $item['group'] }}' }"
                    :aria-expanded="openGroup === '{{ $item['group'] }}'"
                    title="{{ $item['label'] }}"
                >
                    <span style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        {!! $item['icon'] !!}
                    </span>

                    <span
                        class="flex-1 text-left"
                        style="overflow: hidden; white-space: nowrap; transition: opacity 0.2s;"
                        x-bind:style="sidebarOpen ? 'opacity:1' : 'opacity:0; width:0;'"
                    >{{ $item['label'] }}</span>

                    <span
                        style="flex-shrink: 0; display: flex; align-items: center; transition: transform 0.2s, opacity 0.2s;"
                        x-bind:style="[
                            sidebarOpen ? 'opacity:1' : 'opacity:0',
                            openGroup === '{{ $item['group'] }}' ? 'transform: rotate(90deg)' : 'transform: rotate(0deg)'
                        ].join(';')"
                    >
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </span>
                </button>

                <div
                    x-cloak
                    x-show="openGroup === '{{ $item['group'] }}' && sidebarOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    style="margin-top: 2px; margin-left: 16px; padding-left: 12px; border-left: 1px solid rgba(255,255,255,0.1);"
                >
                    @foreach ($item['children'] as $child)
                        <a
                            href="{{ route($child['route']) }}"
                            wire:navigate
                            class="sidebar-item"
                            style="font-size: 13px; padding-top: 6px; padding-bottom: 6px;"
                            @class(['active' => request()->routeIs($child['route'])])
                            aria-current="{{ request()->routeIs($child['route']) ? 'page' : 'false' }}"
                        >{{ $child['label'] }}</a>
                    @endforeach
                </div>
            </div>

        @else

            <a
                href="{{ route($item['route']) }}"
                wire:navigate
                class="sidebar-item mb-0.5"
                @class(['active' => $isRouteActive])
                aria-current="{{ $isRouteActive ? 'page' : 'false' }}"
                title="{{ $item['label'] }}"
            >
                <span style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    {!! $item['icon'] !!}
                </span>
                <span
                    class="flex-1"
                    style="overflow: hidden; white-space: nowrap; transition: opacity 0.2s;"
                    x-bind:style="sidebarOpen ? 'opacity:1' : 'opacity:0; width:0;'"
                >{{ $item['label'] }}</span>
            </a>

        @endif
    @endforeach
</nav>