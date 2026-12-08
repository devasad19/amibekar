<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_post_id',
        'user_id',
        'message',
        'status',
        'applied_at',
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    public function workPost()
    {
        return $this->belongsTo(WorkPost::class, 'work_post_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
