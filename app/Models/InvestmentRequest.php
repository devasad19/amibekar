<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class InvestmentRequest extends Model
{
    use SoftDeletes;

protected $fillable = [
    'user_id',
    'category_id',
    'title',
    'slug',
    'business_name',
    'amount_required',
    'location',
    'business_stage',
    'business_idea_type',
    'investment_model',
    'offered_equity_percentage',
    'offered_profit_share',
    'business_description',
    'fund_usage',
    'application_deadline',
    'status',
    'views',
    'published_at',
];

    protected function casts(): array
    {
        return [
            'amount_required' => 'decimal:2',
            'offered_equity_percentage' => 'decimal:2',
            'offered_profit_share' => 'decimal:2',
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

public function investmentProposals(): HasMany
{
    return $this->hasMany(
        InvestmentProposal::class,
        'investment_request_id'
    );
}



}
