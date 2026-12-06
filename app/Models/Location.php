<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'type',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent()
    {
        return $this->belongsTo(Location::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Location::class, 'parent_id');
    }

    public function profiles()
    {
        return $this->hasMany(UserProfile::class);
    }

    public function organizations()
    {
        return $this->hasMany(Organization::class);
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function workPosts()
    {
        return $this->hasMany(WorkPost::class);
    }
}