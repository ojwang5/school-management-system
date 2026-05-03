<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'exam_id', 'student_id', 'subject_id', 'class_level_id',
        'marks_obtained', 'grade', 'division', 'position', 'remarks', 'recorded_by',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function classLevel()
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public static function calculateGrade(float $marks, int $total = 100): string
    {
        $percentage = ($marks / $total) * 100;
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B';
        if ($percentage >= 60) return 'C';
        if ($percentage >= 50) return 'D';
        if ($percentage >= 40) return 'E';
        return 'F';
    }

    public static function calculateDivision(float $aggregatePoints): string
    {
        if ($aggregatePoints <= 12) return 'Division I';
        if ($aggregatePoints <= 24) return 'Division II';
        if ($aggregatePoints <= 32) return 'Division III';
        if ($aggregatePoints <= 36) return 'Division IV';
        return 'Ungraded';
    }
}
