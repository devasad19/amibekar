<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessApplication extends Model
{
    protected $fillable = [
        'business_post_id',
        'user_id',
        'message',
        'offered_investment',
        'status',
        'applied_at',
        'reviewed_at',
    ];

    protected $casts = [
        'offered_investment' => 'decimal:2',
        'applied_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function businessPost(): BelongsTo
    {
        return $this->belongsTo(BusinessPost::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }







    
}
