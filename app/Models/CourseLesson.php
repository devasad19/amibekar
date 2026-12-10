<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseLesson extends Model
{
    protected $fillable = [
        'section_id',
        'title',
        'content_type',
        'video_url',
        'content',
        'file_path',
        'duration_minutes',
        'is_preview',
        'sort_order',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(CourseSection::class, 'section_id');
    }

    public function progress()
    {
        return $this->hasMany(CourseLessonProgress::class, 'lesson_id');
    }
 






}
