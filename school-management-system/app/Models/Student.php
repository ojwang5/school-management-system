<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'student_id', 'user_id', 'first_name', 'last_name', 'middle_name',
        'date_of_birth', 'gender', 'nationality', 'religion', 'blood_group',
        'address', 'photo', 'guardian_name', 'guardian_phone', 'guardian_email',
        'guardian_relationship', 'medical_conditions', 'admission_date', 'status',
    ];

    protected $casts = ['date_of_birth' => 'date', 'admission_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classes()
    {
        return $this->belongsToMany(ClassLevel::class, 'student_class')
            ->withPivot('academic_year_id')
            ->withTimestamps();
    }

    public function currentClass()
    {
        $currentYear = AcademicYear::current();
        return $this->classes()
            ->wherePivot('academic_year_id', $currentYear?->id)
            ->first();
    }

    public function attendances()
    {
        return $this->hasMany(StudentAttendance::class);
    }

    public function examResults()
    {
        return $this->hasMany(ExamResult::class);
    }

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=198754&color=fff';
    }
}
