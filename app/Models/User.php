<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->hasAnyRole(['admin', 'manager', 'team_leader']);
        }

        if ($panel->getId() === 'agent') {
            return $this->hasAnyRole(['admin', 'manager', 'team_leader', 'agent']);
        }

        return false;
    }

    public function canManageKb(): bool
    {
        return $this->hasAnyRole(['admin', 'manager']);
    }

    public function canApproveKb(): bool
    {
        return $this->hasAnyRole(['admin', 'manager']);
    }

    public function canViewAnalytics(): bool
    {
        return $this->hasAnyRole(['admin', 'manager', 'team_leader'])
            || $this->can('kb.analytics');
    }

    public function canManageUsers(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * @return array<string, string>
     */
    public static function roleLabels(): array
    {
        return [
            // Keep "مسؤول نظام" distinct from "مدير" — managers do not get Users.
            'admin' => 'مسؤول نظام (إدارة المستخدمين)',
            'manager' => 'مدير (محتوى واعتماد)',
            'team_leader' => 'تيم ليدر',
            'agent' => 'موظف',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(KbFavorite::class);
    }
}
