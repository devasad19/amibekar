<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkApplication extends Model
{
    protected $fillable = [
        'work_post_id',
        'user_id',
        'message',
        'status',
        'applied_at',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
        ];
    }

    public function workPost()
    {
        return $this->belongsTo(WorkPost::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}