<?php

// app/Support/Enums/Permission.php
namespace App\Support\Enums;

class Permission
{
    // ── Branch permissions ────────────────────────────────────────
    const BRANCH_VIEW       = 'branch.view';
    const BRANCH_CREATE     = 'branch.create';
    const BRANCH_EDIT       = 'branch.edit';
    const BRANCH_DELETE     = 'branch.delete';

    // ── Member permissions ────────────────────────────────────────
    const MEMBER_VIEW       = 'member.view';
    const MEMBER_CREATE     = 'member.create';
    const MEMBER_EDIT       = 'member.edit';
    const MEMBER_DELETE     = 'member.delete';
    const MEMBER_TRANSFER   = 'member.transfer';
    const MEMBER_IMPORT     = 'member.import';
    const MEMBER_EXPORT     = 'member.export';

    // ── Department permissions ────────────────────────────────────
    const DEPARTMENT_VIEW   = 'department.view';
    const DEPARTMENT_CREATE = 'department.create';
    const DEPARTMENT_EDIT   = 'department.edit';
    const DEPARTMENT_DELETE = 'department.delete';

    // ── Attendance permissions ────────────────────────────────────
    const ATTENDANCE_VIEW   = 'attendance.view';
    const ATTENDANCE_RECORD = 'attendance.record';
    const ATTENDANCE_REPORT = 'attendance.report';

    // ── Finance permissions ───────────────────────────────────────
    const FINANCE_VIEW      = 'finance.view';
    const FINANCE_RECORD    = 'finance.record';
    const FINANCE_EDIT      = 'finance.edit';
    const FINANCE_DELETE    = 'finance.delete';
    const FINANCE_REPORT    = 'finance.report';
    const FINANCE_EXPORT    = 'finance.export';

    // ── Follow-up permissions ─────────────────────────────────────
    const FOLLOWUP_VIEW     = 'followup.view';
    const FOLLOWUP_ASSIGN   = 'followup.assign';
    const FOLLOWUP_MANAGE   = 'followup.manage';

    // ── Visitor permissions ───────────────────────────────────────
    const VISITOR_VIEW      = 'visitor.view';
    const VISITOR_CREATE    = 'visitor.create';
    const VISITOR_EDIT      = 'visitor.edit';

    // ── Communication permissions ─────────────────────────────────
    const COMMUNICATION_VIEW        = 'communication.view';
    const COMMUNICATION_SMS         = 'communication.sms';
    const COMMUNICATION_EMAIL       = 'communication.email';
    const COMMUNICATION_ANNOUNCE    = 'communication.announce';

    // ── Event permissions ─────────────────────────────────────────
    const EVENT_VIEW        = 'event.view';
    const EVENT_CREATE      = 'event.create';
    const EVENT_EDIT        = 'event.edit';
    const EVENT_DELETE      = 'event.delete';

    // ── Report permissions ────────────────────────────────────────
    const REPORT_VIEW       = 'report.view';
    const REPORT_EXPORT     = 'report.export';

    // ── Settings permissions ──────────────────────────────────────
    const SETTINGS_VIEW     = 'settings.view';
    const SETTINGS_GENERAL  = 'settings.general';
    const SETTINGS_BRANDING = 'settings.branding';
    const SETTINGS_DOMAINS  = 'settings.domains';
    const SETTINGS_ROLES    = 'settings.roles';
    const SETTINGS_USERS    = 'settings.users';

    // ── User management permissions ───────────────────────────────
    const USER_VIEW         = 'user.view';
    const USER_INVITE       = 'user.invite';
    const USER_EDIT         = 'user.edit';
    const USER_SUSPEND      = 'user.suspend';

    // ── Platform-only permissions ─────────────────────────────────
    const PLATFORM_TENANT_MANAGE      = 'platform.tenant.manage';
    const PLATFORM_PLAN_MANAGE        = 'platform.plan.manage';
    const PLATFORM_BILLING_VIEW       = 'platform.billing.view';
    const PLATFORM_SUPPORT_ACCESS     = 'platform.support.access';
    const PLATFORM_SYSTEM_HEALTH      = 'platform.system.health';

    // ── Helper — all tenant permissions grouped by role ───────────
    public static function forRole(string $role): array
    {
        return match($role) {

            'hq_admin' => [
                self::BRANCH_VIEW, self::BRANCH_CREATE, self::BRANCH_EDIT, self::BRANCH_DELETE,
                self::MEMBER_VIEW, self::MEMBER_CREATE, self::MEMBER_EDIT, self::MEMBER_DELETE,
                self::MEMBER_TRANSFER, self::MEMBER_IMPORT, self::MEMBER_EXPORT,
                self::DEPARTMENT_VIEW, self::DEPARTMENT_CREATE, self::DEPARTMENT_EDIT, self::DEPARTMENT_DELETE,
                self::ATTENDANCE_VIEW, self::ATTENDANCE_RECORD, self::ATTENDANCE_REPORT,
                self::FINANCE_VIEW, self::FINANCE_RECORD, self::FINANCE_EDIT,
                self::FINANCE_DELETE, self::FINANCE_REPORT, self::FINANCE_EXPORT,
                self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN, self::FOLLOWUP_MANAGE,
                self::VISITOR_VIEW, self::VISITOR_CREATE, self::VISITOR_EDIT,
                self::COMMUNICATION_VIEW, self::COMMUNICATION_SMS,
                self::COMMUNICATION_EMAIL, self::COMMUNICATION_ANNOUNCE,
                self::EVENT_VIEW, self::EVENT_CREATE, self::EVENT_EDIT, self::EVENT_DELETE,
                self::REPORT_VIEW, self::REPORT_EXPORT,
                self::SETTINGS_VIEW, self::SETTINGS_GENERAL, self::SETTINGS_BRANDING,
                self::SETTINGS_DOMAINS, self::SETTINGS_ROLES, self::SETTINGS_USERS,
                self::USER_VIEW, self::USER_INVITE, self::USER_EDIT, self::USER_SUSPEND,
            ],

            'regional_overseer' => [
                self::BRANCH_VIEW,
                self::MEMBER_VIEW, self::MEMBER_CREATE, self::MEMBER_EDIT,
                self::MEMBER_TRANSFER, self::MEMBER_EXPORT,
                self::DEPARTMENT_VIEW, self::DEPARTMENT_CREATE, self::DEPARTMENT_EDIT,
                self::ATTENDANCE_VIEW, self::ATTENDANCE_RECORD, self::ATTENDANCE_REPORT,
                self::FINANCE_VIEW, self::FINANCE_REPORT,
                self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN, self::FOLLOWUP_MANAGE,
                self::VISITOR_VIEW, self::VISITOR_CREATE, self::VISITOR_EDIT,
                self::COMMUNICATION_VIEW, self::COMMUNICATION_ANNOUNCE,
                self::EVENT_VIEW, self::EVENT_CREATE, self::EVENT_EDIT,
                self::REPORT_VIEW, self::REPORT_EXPORT,
                self::USER_VIEW,
            ],

            'branch_pastor' => [
                self::BRANCH_VIEW,
                self::MEMBER_VIEW, self::MEMBER_CREATE, self::MEMBER_EDIT, self::MEMBER_TRANSFER,
                self::DEPARTMENT_VIEW, self::DEPARTMENT_CREATE, self::DEPARTMENT_EDIT,
                self::ATTENDANCE_VIEW, self::ATTENDANCE_RECORD, self::ATTENDANCE_REPORT,
                self::FINANCE_VIEW, self::FINANCE_RECORD, self::FINANCE_REPORT,
                self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN, self::FOLLOWUP_MANAGE,
                self::VISITOR_VIEW, self::VISITOR_CREATE, self::VISITOR_EDIT,
                self::COMMUNICATION_VIEW, self::COMMUNICATION_ANNOUNCE,
                self::EVENT_VIEW, self::EVENT_CREATE, self::EVENT_EDIT,
                self::REPORT_VIEW,
                self::USER_VIEW,
            ],

            'finance_officer' => [
                self::MEMBER_VIEW,
                self::FINANCE_VIEW, self::FINANCE_RECORD, self::FINANCE_EDIT,
                self::FINANCE_DELETE, self::FINANCE_REPORT, self::FINANCE_EXPORT,
                self::REPORT_VIEW, self::REPORT_EXPORT,
            ],

            'department_leader' => [
                self::MEMBER_VIEW, self::MEMBER_CREATE, self::MEMBER_EDIT,
                self::DEPARTMENT_VIEW,
                self::ATTENDANCE_VIEW, self::ATTENDANCE_RECORD,
                self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN,
                self::VISITOR_VIEW, self::VISITOR_CREATE,
                self::EVENT_VIEW, self::EVENT_CREATE,
                self::COMMUNICATION_VIEW,
            ],

            'followup_worker' => [
                self::MEMBER_VIEW,
                self::VISITOR_VIEW, self::VISITOR_CREATE, self::VISITOR_EDIT,
                self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN,
                self::ATTENDANCE_VIEW,
            ],

            'member' => [
                self::MEMBER_VIEW,
                self::ATTENDANCE_VIEW,
                self::EVENT_VIEW,
            ],

            default => [],
        };
    }

    public static function allTenantPermissions(): array
    {
        return [
            self::BRANCH_VIEW, self::BRANCH_CREATE, self::BRANCH_EDIT, self::BRANCH_DELETE,
            self::MEMBER_VIEW, self::MEMBER_CREATE, self::MEMBER_EDIT, self::MEMBER_DELETE,
            self::MEMBER_TRANSFER, self::MEMBER_IMPORT, self::MEMBER_EXPORT,
            self::DEPARTMENT_VIEW, self::DEPARTMENT_CREATE, self::DEPARTMENT_EDIT, self::DEPARTMENT_DELETE,
            self::ATTENDANCE_VIEW, self::ATTENDANCE_RECORD, self::ATTENDANCE_REPORT,
            self::FINANCE_VIEW, self::FINANCE_RECORD, self::FINANCE_EDIT,
            self::FINANCE_DELETE, self::FINANCE_REPORT, self::FINANCE_EXPORT,
            self::FOLLOWUP_VIEW, self::FOLLOWUP_ASSIGN, self::FOLLOWUP_MANAGE,
            self::VISITOR_VIEW, self::VISITOR_CREATE, self::VISITOR_EDIT,
            self::COMMUNICATION_VIEW, self::COMMUNICATION_SMS,
            self::COMMUNICATION_EMAIL, self::COMMUNICATION_ANNOUNCE,
            self::EVENT_VIEW, self::EVENT_CREATE, self::EVENT_EDIT, self::EVENT_DELETE,
            self::REPORT_VIEW, self::REPORT_EXPORT,
            self::SETTINGS_VIEW, self::SETTINGS_GENERAL, self::SETTINGS_BRANDING,
            self::SETTINGS_DOMAINS, self::SETTINGS_ROLES, self::SETTINGS_USERS,
            self::USER_VIEW, self::USER_INVITE, self::USER_EDIT, self::USER_SUSPEND,
        ];
    }

    public static function allPlatformPermissions(): array
    {
        return [
            self::PLATFORM_TENANT_MANAGE,
            self::PLATFORM_PLAN_MANAGE,
            self::PLATFORM_BILLING_VIEW,
            self::PLATFORM_SUPPORT_ACCESS,
            self::PLATFORM_SYSTEM_HEALTH,
        ];
    }
}