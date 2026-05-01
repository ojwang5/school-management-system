<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    protected $fillable = [
        'staff_id', 'date', 'status', 'check_in', 'check_out', 'remarks',
    ];

    protected $casts = ['date' => 'date'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
