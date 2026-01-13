<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradingWeight extends Model
{
    protected $fillable = [
        'course_id',
        'quiz_weight',
        'task_weight',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
