<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'type',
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
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function workPosts()
    {
        return $this->hasMany(WorkPost::class);
    }


public function investmentOffers(): HasMany
{
    return $this->hasMany(InvestmentOffer::class);
}

public function investmentRequests(): HasMany
{
    return $this->hasMany(InvestmentRequest::class);
}






}