<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoleDashboardSetting extends Model
{
    protected $fillable = [
        'role_id',
        'title',
        'subtitle',
        'welcome_text',
        'widgets',
        'design_settings',
    ];

    protected $casts = [
        'widgets' => 'array',
        'design_settings' => 'array',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
