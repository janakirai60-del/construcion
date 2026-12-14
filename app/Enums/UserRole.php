<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Editor = 'editor';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Administrator',
            self::Admin => 'Administrator',
            self::Editor => 'Editor',
        };
    }

    /** @return array<int, string> */
    public function permissions(): array
    {
        return match ($this) {
            self::SuperAdmin => ['*'],
            self::Admin => [
                'dashboard.view',
                'services.manage',
                'projects.manage',
                'blog.manage',
                'categories.manage',
                'gallery.manage',
                'team.manage',
                'testimonials.manage',
                'settings.manage',
                'enquiries.manage',
            ],
            self::Editor => [
                'dashboard.view',
                'blog.manage',
            ],
        };
    }

    public function hasPermission(string $permission): bool
    {
        $permissions = $this->permissions();

        return in_array('*', $permissions, true) || in_array($permission, $permissions, true);
    }

    public function canManageUsers(): bool
    {
        return $this === self::SuperAdmin;
    }
}
