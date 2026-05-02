<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name', 'motto', 'address', 'phone', 'email', 'website',
        'logo', 'currency', 'status', 'subscription_plan',
        'subscription_expires_at', 'notes',
    ];

    protected $casts = [
        'subscription_expires_at' => 'datetime',
    ];

    public function users()       { return $this->hasMany(User::class); }
    public function students()    { return $this->hasMany(Student::class); }
    public function staff()       { return $this->hasMany(Staff::class); }
    public function academicYears() { return $this->hasMany(AcademicYear::class); }
    public function terms()       { return $this->hasMany(Term::class); }
    public function classLevels() { return $this->hasMany(ClassLevel::class); }
    public function subjects()    { return $this->hasMany(Subject::class); }
    public function exams()       { return $this->hasMany(Exam::class); }
    public function feePayments() { return $this->hasMany(FeePayment::class); }
    public function announcements() { return $this->hasMany(Announcement::class); }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo
            ? asset('storage/' . $this->logo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1e3a5f&color=fff&size=128&bold=true';
    }

    public function getTotalStudentsAttribute(): int
    {
        return $this->students()->where('status', 'active')->count();
    }

    public function getTotalStaffAttribute(): int
    {
        return $this->staff()->where('status', 'active')->count();
    }

    public function getTotalRevenueAttribute(): float
    {
        return $this->feePayments()->sum('amount_paid');
    }

    public function isActive(): bool { return $this->status === 'active'; }
    public function isSuspended(): bool { return $this->status === 'suspended'; }
}
