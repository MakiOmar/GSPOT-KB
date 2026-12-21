<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'approval_status', 'approved_at', 'approved_by'])]
#[Hidden(['password', 'remember_token', 'pos_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    public const APPROVAL_PENDING = 'pending';

    public const APPROVAL_APPROVED = 'approved';

    public const APPROVAL_REJECTED = 'rejected';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'approved_at' => 'datetime',
            'pos_token' => 'encrypted',
            'pos_token_expires_at' => 'datetime',
        ];
    }

    public function hasValidPosToken(): bool
    {
        return filled($this->pos_token)
            && $this->pos_token_expires_at !== null
            && $this->pos_token_expires_at->isFuture();
    }

    public function clearPosLink(): void
    {
        $this->forceFill([
            'pos_user_id' => null,
            'pos_username' => null,
            'pos_token' => null,
            'pos_token_expires_at' => null,
        ])->save();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->isApproved()) {
            return false;
        }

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

    public function isPendingApproval(): bool
    {
        return $this->approval_status === self::APPROVAL_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->approval_status === self::APPROVAL_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->approval_status === self::APPROVAL_REJECTED;
    }

    public function approve(?User $actor = null): void
    {
        $this->forceFill([
            'approval_status' => self::APPROVAL_APPROVED,
            'approved_at' => now(),
            'approved_by' => $actor?->id,
        ])->save();

        if ($this->roles()->count() === 0) {
            $this->assignRole('agent');
        }
    }

    public function reject(?User $actor = null): void
    {
        $this->syncRoles([]);

        $this->forceFill([
            'approval_status' => self::APPROVAL_REJECTED,
            'approved_at' => null,
            'approved_by' => $actor?->id,
        ])->save();
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopePendingApproval(Builder $query): Builder
    {
        return $query->where('approval_status', self::APPROVAL_PENDING);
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

    /**
     * @return array<string, string>
     */
    public static function approvalStatusLabels(): array
    {
        return [
            self::APPROVAL_PENDING => 'بانتظار الموافقة',
            self::APPROVAL_APPROVED => 'مقبول',
            self::APPROVAL_REJECTED => 'مرفوض',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(KbFavorite::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(self::class, 'approved_by');
    }
}
