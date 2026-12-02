<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/** Least-privilege role model. Re-runnable: syncs permissions on every deploy. */
class RolesAndPermissionsSeeder extends Seeder
{
    public const PERMISSIONS = [
        'content.view', 'content.edit', 'content.delete', 'content.review', 'content.publish', 'content.self-approve',
        'people.manage', 'publications.manage', 'documents.manage', 'menus.manage', 'redirects.manage',
        'users.manage', 'security.manage', 'compliance.manage', 'audit.view', 'branding.manage', 'media.manage', 'media.delete',
    ];

    public const ROLES = [
        // Full control. Keep to two named officers.
        'super-admin' => self::PERMISSIONS,
        // CISO / IT security: networks, sessions, audit, compliance. No content publishing.
        'security-admin' => ['security.manage', 'audit.view', 'compliance.manage', 'users.manage', 'content.view'],
        // Web coordinator: everything editorial.
        'content-manager' => ['content.view', 'content.edit', 'content.delete', 'content.review', 'content.publish', 'people.manage', 'publications.manage', 'documents.manage', 'menus.manage', 'redirects.manage', 'branding.manage', 'media.manage', 'media.delete'],
        // Approver (e.g. Dean / Registrar's office).
        'reviewer' => ['content.view', 'content.review'],
        // Section editors (academic office, library, stores).
        'editor' => ['content.view', 'content.edit', 'documents.manage', 'media.manage'],
        // Faculty coordinators maintaining people and publication lists.
        'academic-data-editor' => ['content.view', 'people.manage', 'publications.manage', 'media.manage'],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (self::PERMISSIONS as $p) {
            Permission::findOrCreate($p, 'web');
        }
        foreach (self::ROLES as $role => $perms) {
            Role::findOrCreate($role, 'web')->syncPermissions($perms);
        }
    }
}
