<?php

namespace App\Support;

use App\Models\AdminUser;

/**
 * Admin roles and what each may do. Abilities are checked by the `ability:` route middleware and the sidebar.
 *  dashboard         the overview with enquiry statistics
 *  enquiries.view    read enquiries
 *  enquiries.manage  change status, add notes, retry GHL/Sheet sync, export CSV
 *  enquiries.delete  delete an enquiry
 *  content           pages, home blocks, inner pages, menus, media, packages, tour types, destinations, quiz, blog, testimonials, FAQs
 *  design            colours, fonts, buttons
 *  settings          site settings, trust & tracking, GoHighLevel, Google Sheet
 *  users             admin accounts and roles
 */
class AdminRoles
{
    public const ROLES = [
        'admin' => [
            'label' => 'Admin',
            'description' => 'Full access, including settings, integrations, design and admin accounts.',
            'abilities' => ['*'],
        ],
        'editor' => [
            'label' => 'Editor',
            'description' => 'Edits the website content (pages, tours, blog, media, menus). No enquiries, settings or accounts.',
            'abilities' => ['content'],
        ],
        'sales' => [
            'label' => 'Sales',
            'description' => 'Works the enquiries (status, notes, retry sync, export) and sees the dashboard. Cannot edit the site.',
            'abilities' => ['dashboard', 'enquiries.view', 'enquiries.manage'],
        ],
        'viewer' => [
            'label' => 'Viewer',
            'description' => 'Read-only: the dashboard and the enquiries list. Cannot change anything.',
            'abilities' => ['dashboard', 'enquiries.view'],
        ],
    ];

    public static function keys(): array
    {
        return array_keys(self::ROLES);
    }

    public static function label(?string $role): string
    {
        return self::ROLES[$role]['label'] ?? ucfirst((string) $role);
    }

    public static function allows(?string $role, string $ability): bool
    {
        $abilities = self::ROLES[$role]['abilities'] ?? [];

        return in_array('*', $abilities, true) || in_array($ability, $abilities, true);
    }

    /** First screen a user may open (login lands here when there is no "intended" page). */
    public static function homeRoute(?AdminUser $user): string
    {
        foreach ([['dashboard', 'admin.dashboard'], ['enquiries.view', 'admin.enquiries.index'], ['content', 'admin.pages.index']] as [$ability, $route]) {
            if ($user?->hasAbility($ability)) {
                return $route;
            }
        }

        return 'admin.login';
    }
}
