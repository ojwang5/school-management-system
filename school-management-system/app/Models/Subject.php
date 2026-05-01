<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'description', 'is_elective'];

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
