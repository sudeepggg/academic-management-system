<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'assignment_marks',
        'mid_term_marks',
        'final_marks',
        'total_marks',
        'grade',
    ];

    protected $casts = [
        'assignment_marks' => 'decimal:2',
        'mid_term_marks' => 'decimal:2',
        'final_marks' => 'decimal:2',
        'total_marks' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    protected static function booted()
    {
        static::saving(function ($mark) {
            $assignment = is_null($mark->assignment_marks) ? 0 : (float) $mark->assignment_marks;
            $mid = is_null($mark->mid_term_marks) ? 0 : (float) $mark->mid_term_marks;
            $final = is_null($mark->final_marks) ? 0 : (float) $mark->final_marks;

            $mark->total_marks = round(
                ($assignment * 0.20) +
                ($mid * 0.30) +
                ($final * 0.50),
                2
            );

            $mark->grade = match (true) {
                $mark->total_marks >= 90 => 'A+',
                $mark->total_marks >= 80 => 'A',
                $mark->total_marks >= 70 => 'B',
                $mark->total_marks >= 60 => 'C',
                $mark->total_marks >= 50 => 'D',
                default => 'F',
            };
        });
    }
}
