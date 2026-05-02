<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Term extends Model
{
    use SchoolScoped;
    protected $fillable = ['school_id', 'academic_year_id', 'name', 'start_date', 'end_date', 'is_current'];

    protected $casts = ['is_current' => 'boolean', 'start_date' => 'date', 'end_date' => 'date'];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function studentAttendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public static function current()
    {
        return static::where('is_current', true)->first();
    }
}
