<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles')
            ->withPivot(['status', 'activated_at'])
            ->withTimestamps();
    }
public function profiles()
{
    return $this->hasMany(RoleProfile::class);
}

public function modules()
{
    return $this->belongsToMany(
        \App\Models\Module::class,
        'role_modules'
    )
    ->withPivot(['can_view', 'sort_order'])
    ->withTimestamps();
}

public function dashboardSetting()
{
    return $this->hasOne(
        \App\Models\RoleDashboardSetting::class
    );
}
















}
