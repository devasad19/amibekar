<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestmentProposal extends Model
{
    protected $fillable = [
        'investment_offer_id',
        'investment_request_id',
        'sender_user_id',
        'receiver_user_id',
        'proposal_type',
        'proposed_amount',
        'equity_percentage',
        'profit_share_percentage',
        'message',
        'status',
        'reviewed_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'proposed_amount' => 'decimal:2',
            'equity_percentage' => 'decimal:2',
            'profit_share_percentage' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function investmentOffer(): BelongsTo
    {
        return $this->belongsTo(InvestmentOffer::class);
    }

    public function investmentRequest(): BelongsTo
    {
        return $this->belongsTo(InvestmentRequest::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_user_id');
    }
}
