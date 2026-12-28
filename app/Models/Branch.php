<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'code',
        'name',
        'address',
        'phone',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_active' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_branch_roles'
        )->withPivot('role_id', 'is_primary')
         ->withTimestamps();
    }

    public function userBranchRoles(): HasMany
    {
        return $this->hasMany(UserBranchRole::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function activeCouriers()
    {
        return User::query()
            ->where('is_active', true)
            ->whereHas('branchRoles', function ($query) {
                $query->where('branch_id', $this->id)
                    ->whereHas('role', fn ($r) => $r->where('name', 'kurir'));
            })
            ->orderBy('name')
            ->get();
    }
}