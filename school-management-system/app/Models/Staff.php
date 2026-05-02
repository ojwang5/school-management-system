<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'staff_id', 'user_id', 'first_name', 'last_name', 'date_of_birth',
        'gender', 'nationality', 'phone', 'address', 'photo',
        'qualification', 'type', 'joining_date', 'salary', 'status',
    ];

    protected $casts = ['date_of_birth' => 'date', 'joining_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendances()
    {
        return $this->hasMany(StaffAttendance::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=0d6efd&color=fff';
    }
}
