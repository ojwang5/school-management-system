<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use SchoolScoped;
    protected $fillable = ['school_id', 'name', 'start_date', 'end_date', 'is_current'];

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
