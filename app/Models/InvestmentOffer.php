<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;


class InvestmentOffer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'investment_min',
        'investment_max',
        'investment_type',
        'location',
        'investment_terms',
        'description',
        'application_deadline',
        'status',
        'views',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'investment_min' => 'decimal:2',
            'investment_max' => 'decimal:2',
            'application_deadline' => 'date',
            'published_at' => 'datetime',
            'views' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(InvestmentProposal::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at');
    }

    public function scopeOwnedBy(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }


public function applications(): HasMany
{
    return $this->hasMany(InvestmentProposal::class, 'investment_offer_id')
        ->where('proposal_type', 'application')
        ->where('status', '!=', 'withdrawn')
        ->with('sender');
}

}
