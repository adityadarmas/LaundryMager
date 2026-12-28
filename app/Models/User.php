<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Role global pengguna
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles'
        )->withTimestamps();
    }

    // Cabang tempat pengguna bekerja
    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(
            Branch::class,
            'user_branch_roles'
        )->withPivot('role_id', 'is_primary')
         ->withTimestamps();
    }

    // Daftar role pengguna pada setiap cabang
    public function branchRoles(): HasMany
    {
        return $this->hasMany(UserBranchRole::class);
    }

    // Periksa role global
    public function hasGlobalRole(string $role): bool
    {
        return $this->roles()
            ->where('name', $role)
            ->exists();
    }

    // Periksa role pada cabang tertentu
    public function hasBranchRole(
        int $branchId,
        string $role
    ): bool {
        return $this->branchRoles()
            ->where('branch_id', $branchId)
            ->whereHas('role', function ($query) use ($role) {
                $query->where('name', $role);
            })
            ->exists();
    }

    // Periksa apakah user memiliki salah satu role global atau cabang
    public function hasAnyRole(string ...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasGlobalRole($role)) {
                return true;
            }

            if ($this->branchRoles()
                ->whereHas('role', function ($query) use ($role) {
                    $query->where('name', $role);
                })
                ->exists()) {
                return true;
            }
        }

        return false;
    }

    public function orderNotifications(): HasMany
    {
        return $this->hasMany(OrderNotification::class);
    }

    public function unreadOrderNotificationsCount(): int
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('order_notifications')) {
            return 0;
        }

        return $this->orderNotifications()->whereNull('read_at')->count();
    }

    /**
     * Kembalikan ID cabang tempat user memegang salah satu role tertentu.
     *
     * @return array<int, int>
     */
    public function branchIdsForRole(string ...$roles): array
    {
        return $this->branchRoles()
            ->whereHas('role', fn ($query) => $query->whereIn('name', $roles))
            ->pluck('branch_id')
            ->unique()
            ->values()
            ->all();
    }
}
