<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Staff = 'staff';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => __('roles.super_admin'),
            self::Admin => __('roles.admin'),
            self::Staff => __('roles.staff'),
            self::Student => __('roles.student'),
        };
    }

    public function canManageUsers(): bool
    {
        return $this === self::SuperAdmin;
    }

    public function canAssignTickets(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin], true);
    }

    public function canProcessTickets(): bool
    {
        return $this === self::Staff;
    }

    public function canSubmitTickets(): bool
    {
        return $this === self::Student;
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
