<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = ['name', 'start_date', 'end_date', 'is_current'];

    protected $casts = ['is_current' => 'boolean', 'start_date' => 'date', 'end_date' => 'date'];

    public function terms()
    {
        return $this->hasMany(Term::class);
    }

    public function classSubjects()
    {
        return $this->hasMany(ClassLevel::class);
    }

    public static function current()
    {
        return static::where('is_current', true)->first();
    }
}
