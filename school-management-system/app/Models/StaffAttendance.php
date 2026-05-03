<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'staff_id', 'date', 'status', 'check_in', 'check_out', 'remarks',
    ];

    protected $casts = ['date' => 'date'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
