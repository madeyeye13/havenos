<?php

// app/Livewire/Tenant/Navigation.php

namespace App\Livewire\Tenant;

use App\Support\Enums\Permission;
use App\Support\Tenancy\TenantContext;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Navigation extends Component
{
    // No Livewire open/close state — Alpine owns it entirely

    #[Computed]
    public function navItems(): array
    {
        $user = auth()->user();

        $items = [
            [
                'group'      => 'dashboard',
                'label'      => 'Dashboard',
                'icon'       => $this->icon('grid'),
                'route'      => 'tenant.dashboard',
                'permission' => null,
                'children'   => [],
            ],
            [
                'group'      => 'members',
                'label'      => 'Members',
                'icon'       => $this->icon('users'),
                'route'      => 'tenant.members.index',
                'permission' => Permission::MEMBER_VIEW,
                'children'   => [
                    ['label' => 'All members', 'route' => 'tenant.members.index'],
                    ['label' => 'Add member',  'route' => 'tenant.members.create',  'permission' => Permission::MEMBER_CREATE],
                    ['label' => 'Import',      'route' => 'tenant.members.import',   'permission' => Permission::MEMBER_IMPORT],
                ],
            ],
            [
                'group'      => 'visitors',
                'label'      => 'Visitors',
                'icon'       => $this->icon('user-plus'),
                'route'      => 'tenant.visitors.index',
                'permission' => Permission::VISITOR_VIEW,
                'children'   => [
                    ['label' => 'All visitors',     'route' => 'tenant.visitors.index'],
                    ['label' => 'Register visitor', 'route' => 'tenant.visitors.create', 'permission' => Permission::VISITOR_CREATE],
                    ['label' => 'Follow-up',        'route' => 'tenant.followup.index',  'permission' => Permission::FOLLOWUP_VIEW],
                ],
            ],
            [
                'group'      => 'attendance',
                'label'      => 'Attendance',
                'icon'       => $this->icon('check-square'),
                'route'      => 'tenant.attendance.index',
                'permission' => Permission::ATTENDANCE_VIEW,
                'children'   => [
                    ['label' => 'Overview', 'route' => 'tenant.attendance.index'],
                    ['label' => 'Record',   'route' => 'tenant.attendance.record',  'permission' => Permission::ATTENDANCE_RECORD],
                    ['label' => 'Reports',  'route' => 'tenant.attendance.reports', 'permission' => Permission::ATTENDANCE_REPORT],
                ],
            ],
            [
                'group'      => 'finance',
                'label'      => 'Finance',
                'icon'       => $this->icon('dollar-sign'),
                'route'      => 'tenant.finance.index',
                'permission' => Permission::FINANCE_VIEW,
                'children'   => [
                    ['label' => 'Dashboard', 'route' => 'tenant.finance.index'],
                    ['label' => 'Tithes',    'route' => 'tenant.finance.tithes',    'permission' => Permission::FINANCE_RECORD],
                    ['label' => 'Offerings', 'route' => 'tenant.finance.offerings', 'permission' => Permission::FINANCE_RECORD],
                    ['label' => 'Expenses',  'route' => 'tenant.finance.expenses',  'permission' => Permission::FINANCE_RECORD],
                    ['label' => 'Reports',   'route' => 'tenant.finance.reports',   'permission' => Permission::FINANCE_REPORT],
                ],
            ],
            [
                'group'      => 'departments',
                'label'      => 'Departments',
                'icon'       => $this->icon('briefcase'),
                'route'      => 'tenant.departments.index',
                'permission' => Permission::DEPARTMENT_VIEW,
                'children'   => [
                    ['label' => 'All departments', 'route' => 'tenant.departments.index'],
                    ['label' => 'Add department',  'route' => 'tenant.departments.create', 'permission' => Permission::DEPARTMENT_CREATE],
                ],
            ],
            [
                'group'      => 'branches',
                'label'      => 'Branches',
                'icon'       => $this->icon('git-branch'),
                'route'      => 'tenant.branches.index',
                'permission' => Permission::BRANCH_VIEW,
                'children'   => [
                    ['label' => 'All branches', 'route' => 'tenant.branches.index'],
                    ['label' => 'Add branch',   'route' => 'tenant.branches.create', 'permission' => Permission::BRANCH_CREATE],
                ],
            ],
            [
                'group'      => 'communication',
                'label'      => 'Communication',
                'icon'       => $this->icon('message-circle'),
                'route'      => 'tenant.communication.index',
                'permission' => Permission::COMMUNICATION_VIEW,
                'children'   => [
                    ['label' => 'Hub',   'route' => 'tenant.communication.index'],
                    ['label' => 'SMS',   'route' => 'tenant.communication.sms',   'permission' => Permission::COMMUNICATION_SMS],
                    ['label' => 'Email', 'route' => 'tenant.communication.email', 'permission' => Permission::COMMUNICATION_EMAIL],
                ],
            ],
            [
                'group'      => 'events',
                'label'      => 'Events',
                'icon'       => $this->icon('calendar'),
                'route'      => 'tenant.events.index',
                'permission' => Permission::EVENT_VIEW,
                'children'   => [
                    ['label' => 'All events', 'route' => 'tenant.events.index'],
                    ['label' => 'Add event',  'route' => 'tenant.events.create', 'permission' => Permission::EVENT_CREATE],
                ],
            ],
            [
                'group'      => 'reports',
                'label'      => 'Reports',
                'icon'       => $this->icon('pie-chart'),
                'route'      => 'tenant.reports.index',
                'permission' => Permission::REPORT_VIEW,
                'children'   => [
                    ['label' => 'Overview', 'route' => 'tenant.reports.index'],
                    ['label' => 'Growth',   'route' => 'tenant.reports.growth'],
                    ['label' => 'Finance',  'route' => 'tenant.reports.finance'],
                ],
            ],
            [
                'group'      => 'settings',
                'label'      => 'Settings',
                'icon'       => $this->icon('settings'),
                'route'      => 'tenant.settings.general',
                'permission' => Permission::SETTINGS_VIEW,
                'children'   => [
                    ['label' => 'General',      'route' => 'tenant.settings.general'],
                    ['label' => 'Branding',     'route' => 'tenant.settings.branding',     'permission' => Permission::SETTINGS_BRANDING],
                    ['label' => 'Theme',        'route' => 'tenant.settings.theme',         'permission' => Permission::SETTINGS_BRANDING],
                    ['label' => 'Domains',      'route' => 'tenant.settings.domains',       'permission' => Permission::SETTINGS_DOMAINS],
                    ['label' => 'Users',        'route' => 'tenant.settings.users',         'permission' => Permission::SETTINGS_USERS],
                    ['label' => 'Roles',        'route' => 'tenant.settings.roles',         'permission' => Permission::SETTINGS_ROLES],
                    ['label' => 'Subscription', 'route' => 'tenant.settings.subscription'],
                ],
            ],
        ];

        // Filter top-level items by permission
        $filtered = array_values(array_filter($items, function ($item) use ($user) {
            if (is_null($item['permission'])) return true;
            return $user?->can($item['permission']);
        }));

        // Filter each item's children by their individual permissions
        return array_map(function ($item) use ($user) {
            if (! empty($item['children'])) {
                $item['children'] = array_values(array_filter(
                    $item['children'],
                    function ($child) use ($user) {
                        if (empty($child['permission'])) return true;
                        return $user?->can($child['permission']);
                    }
                ));
            }
            return $item;
        }, $filtered);
    }

    // Active branch name shown at top of sidebar for context
    #[Computed]
    public function activeBranch(): ?string
    {
        $branchId = session('active_branch_id');

        if (! $branchId) {
            return TenantContext::get()?->name;
        }

        return \App\Models\Tenant\Branch::find($branchId)?->name;
    }

    // Resolved once on render, passed to Alpine as initial state
    public function resolveActiveGroup(): string
    {
        $current = request()->route()?->getName() ?? '';

        return match (true) {
            str_starts_with($current, 'tenant.members')       => 'members',
            str_starts_with($current, 'tenant.visitors')      => 'visitors',
            str_starts_with($current, 'tenant.followup')      => 'visitors',
            str_starts_with($current, 'tenant.attendance')    => 'attendance',
            str_starts_with($current, 'tenant.finance')       => 'finance',
            str_starts_with($current, 'tenant.departments')   => 'departments',
            str_starts_with($current, 'tenant.branches')      => 'branches',
            str_starts_with($current, 'tenant.communication') => 'communication',
            str_starts_with($current, 'tenant.events')        => 'events',
            str_starts_with($current, 'tenant.reports')       => 'reports',
            str_starts_with($current, 'tenant.settings')      => 'settings',
            default                                            => 'dashboard',
        };
    }

    private function icon(string $name): string
    {
        $icons = [
            'grid'           => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
            'users'          => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            'user-plus'      => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>',
            'check-square'   => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            'dollar-sign'    => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
            'briefcase'      => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
            'git-branch'     => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>',
            'message-circle' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
            'calendar'       => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
            'pie-chart'      => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>',
            'settings'       => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
        ];

        return $icons[$name] ?? '';
    }

    public function render()
    {
        return view('livewire.tenant.navigation');
    }
}