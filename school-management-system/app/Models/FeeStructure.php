<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'name', 'class_level_id', 'term_id',
        'tuition_fee', 'boarding_fee', 'activity_fee', 'exam_fee', 'library_fee', 'other_fees',
    ];

    public function classLevel()
    {
        return $this->belongsTo(ClassLevel::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function getTotalAttribute(): float
    {
        return $this->tuition_fee + $this->boarding_fee + $this->activity_fee
            + $this->exam_fee + $this->library_fee + $this->other_fees;
    }
}
