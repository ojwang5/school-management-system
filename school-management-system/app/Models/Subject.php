<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use SchoolScoped;
    protected $fillable = ['school_id', 'name', 'code', 'description', 'is_elective'];

    protected $casts = ['is_elective' => 'boolean'];

    public function classes()
    {
        return $this->belongsToMany(ClassLevel::class, 'class_subject')
            ->withPivot('teacher_user_id', 'academic_year_id')
            ->withTimestamps();
    }

    public function examResults()
    {
        return $this->hasMany(ExamResult::class);
    }
}
