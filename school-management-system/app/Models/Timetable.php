<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'class_level_id', 'subject_id', 'teacher_user_id', 'academic_year_id',
        'day', 'start_time', 'end_time', 'room',
    ];

    public function classLevel()
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
