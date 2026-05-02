<?php

namespace App\Models;

use App\Traits\SchoolScoped;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use SchoolScoped;
    protected $fillable = [
        'school_id',
        'receipt_number', 'student_id', 'term_id', 'amount_due', 'amount_paid',
        'balance', 'payment_method', 'transaction_reference', 'payment_date', 'notes', 'received_by',
    ];

    protected $casts = ['payment_date' => 'date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
