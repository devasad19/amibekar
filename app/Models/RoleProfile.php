<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleProfile extends Model
{
    protected $fillable = [
        'user_id',
        'role_id',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}