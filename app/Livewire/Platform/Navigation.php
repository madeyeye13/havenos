<?php

// app/Livewire/Platform/Navigation.php

namespace App\Livewire\Platform;

use App\Support\Enums\Permission;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Navigation extends Component
{
    // No Livewire state for open/close — Alpine handles that entirely.
    // This prevents the collapse bug where wire:click caused a re-render
    // that reset the open group back to the route-derived default.

    #[Computed]
    public function navItems(): array
    {
        $user = auth()->user();

        $items = [
            [
                'group'      => 'overview',
                'label'      => 'Overview',
                'icon'       => $this->icon('grid'),
                'route'      => 'platform.dashboard',
                'permission' => null,
                'children'   => [],
            ],
            [
                'group'      => 'churches',
                'label'      => 'Churches',
                'icon'       => $this->icon('building'),
                'route'      => 'platform.tenants.index',
                'permission' => Permission::PLATFORM_TENANT_MANAGE,
                'children'   => [
                    ['label' => 'All churches', 'route' => 'platform.tenants.index'],
                    ['label' => 'Add church',   'route' => 'platform.tenants.create'],
                ],
            ],
            [
                'group'      => 'billing',
                'label'      => 'Billing',
                'icon'       => $this->icon('credit-card'),
                'route'      => 'platform.billing.index',
                'permission' => Permission::PLATFORM_BILLING_VIEW,
                'children'   => [
                    ['label' => 'Overview',      'route' => 'platform.billing.index'],
                    ['label' => 'Subscriptions', 'route' => 'platform.billing.subscriptions'],
                ],
            ],
            [
                'group'      => 'plans',
                'label'      => 'Plans',
                'icon'       => $this->icon('layers'),
                'permission' => Permission::PLATFORM_PLAN_MANAGE,
                'route'      => 'platform.plans.index',
                'children'   => [
                    ['label' => 'All plans', 'route' => 'platform.plans.index'],
                    ['label' => 'Add plan',  'route' => 'platform.plans.create'],
                ],
            ],
            [
                'group'      => 'themes',
                'label'      => 'Themes',
                'icon'       => $this->icon('palette'),
                'permission' => Permission::PLATFORM_PLAN_MANAGE,
                'route'      => 'platform.themes.index',
                'children'   => [
                    ['label' => 'Palettes',    'route' => 'platform.themes.index'],
                    ['label' => 'Add palette', 'route' => 'platform.themes.palettes.create'],
                    ['label' => 'Add font',    'route' => 'platform.themes.fonts.create'],
                ],
            ],
            [
                'group'      => 'domains',
                'label'      => 'Domains',
                'icon'       => $this->icon('globe'),
                'permission' => Permission::PLATFORM_TENANT_MANAGE,
                'route'      => 'platform.domains.index',
                'children'   => [],
            ],
            [
                'group'      => 'support',
                'label'      => 'Support',
                'icon'       => $this->icon('headphones'),
                'permission' => Permission::PLATFORM_SUPPORT_ACCESS,
                'route'      => 'platform.support.index',
                'children'   => [],
            ],
            [
                'group'      => 'analytics',
                'label'      => 'Analytics',
                'icon'       => $this->icon('bar-chart'),
                'permission' => Permission::PLATFORM_TENANT_MANAGE,
                'route'      => 'platform.analytics',
                'children'   => [],
            ],
            [
                'group'      => 'health',
                'label'      => 'System health',
                'icon'       => $this->icon('activity'),
                'permission' => Permission::PLATFORM_SYSTEM_HEALTH,
                'route'      => 'platform.health',
                'children'   => [],
            ],
        ];

        return array_values(array_filter($items, function ($item) use ($user) {
            if (is_null($item['permission'])) return true;
            return $user?->can($item['permission']);
        }));
    }

    // Called once during render and passed into Alpine x-data as the
    // initial open group. After that Alpine manages state locally.
    public function resolveActiveGroup(): string
    {
        $current = request()->route()?->getName() ?? '';

        return match (true) {
            str_starts_with($current, 'platform.tenants')   => 'churches',
            str_starts_with($current, 'platform.billing')   => 'billing',
            str_starts_with($current, 'platform.plans')     => 'plans',
            str_starts_with($current, 'platform.themes')    => 'themes',
            str_starts_with($current, 'platform.domains')   => 'domains',
            str_starts_with($current, 'platform.support')   => 'support',
            str_starts_with($current, 'platform.analytics') => 'analytics',
            str_starts_with($current, 'platform.health')    => 'health',
            default                                          => 'overview',
        };
    }

    private function icon(string $name): string
    {
        $icons = [
            'grid'        => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
            'building'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
            'credit-card' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
            'layers'      => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
            'palette'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>',
            'globe'       => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
            'headphones'  => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
            'bar-chart'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/></svg>',
            'activity'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        ];

        return $icons[$name] ?? '';
    }

    public function render()
    {
        return view('livewire.platform.navigation');
    }
}