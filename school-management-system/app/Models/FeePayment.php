<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    protected $fillable = [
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
