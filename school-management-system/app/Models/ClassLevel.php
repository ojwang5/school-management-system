<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class ClassLevel extends Model
{
    use SchoolScoped;
    protected $fillable = ['school_id', 'name', 'stream', 'section', 'capacity', 'class_teacher_id'];

    public function classTeacher()
    {
        return $this->belongsTo(User::class, 'class_teacher_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subject')
            ->withPivot('teacher_user_id', 'academic_year_id')
            ->withTimestamps();
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_class')
            ->withPivot('academic_year_id')
            ->withTimestamps();
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class);
    }

    public function getFullNameAttribute(): string
    {
        $name = $this->name;
        if ($this->stream) $name .= ' ' . $this->stream;
        if ($this->section) $name .= ' (' . $this->section . ')';
        return $name;
    }
}
