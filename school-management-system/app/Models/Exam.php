<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'name', 'type', 'term_id', 'academic_year_id', 'start_date', 'end_date', 'total_marks', 'pass_marks',
    ];

    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function results()
    {
        return $this->hasMany(ExamResult::class);
    }
}
