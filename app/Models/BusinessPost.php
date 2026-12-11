<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusinessPost extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'post_type',
        'title',
        'slug',
        'short_description',
        'description',
        'location',

        'contact_name',
        'contact_phone',
        'contact_whatsapp',
        'contact_email',

        'investment_min',
        'investment_max',
        'investment_required',
        'application_deadline',
        'status',
        'views',
        'published_at',
    ];

    protected $casts = [
        'investment_min' => 'decimal:2',
        'investment_max' => 'decimal:2',
        'investment_required' => 'boolean',
        'application_deadline' => 'date',
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(BusinessApplication::class);
    }

    public function scopeOpportunities($query)
    {
        return $query->where('post_type', 'opportunity');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
