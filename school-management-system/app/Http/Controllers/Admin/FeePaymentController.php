<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\Student;
use App\Models\Term;
use App\Models\FeeStructure;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FeePaymentController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index(Request $request)
    {
        $query = FeePayment::with(['student', 'term', 'receivedBy']);

        if ($request->search) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('student_id', 'like', "%$search%");
            })->orWhere('receipt_number', 'like', "%$search%");
        }

        if ($request->term_id) $query->where('term_id', $request->term_id);

        $payments = $query->latest()->paginate(20)->withQueryString();
        $terms    = Term::with('academicYear')->get();

        $totalCollected = FeePayment::when($request->term_id, fn ($q) => $q->where('term_id', $request->term_id))->sum('amount_paid');
        $totalBalance   = FeePayment::when($request->term_id, fn ($q) => $q->where('term_id', $request->term_id))->sum('balance');

        return view('admin.fee-payments.index', compact('payments', 'terms', 'totalCollected', 'totalBalance'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->orderBy('first_name')->get();
        $terms    = Term::with('academicYear')->get();
        return view('admin.fee-payments.create', compact('students', 'terms'));
    }

    public function getFeeStructure(Request $request)
    {
        $student = Student::with(['classes' => function ($q) {
            $q->latest('student_class.created_at');
        }])->find($request->student_id);

        if (!$student) return response()->json(['error' => 'Student not found'], 404);

        $classLevel = $student->classes->first();
        if (!$classLevel) return response()->json(['total' => 0]);

        $feeStructure = FeeStructure::where('class_level_id', $classLevel->id)
            ->where('term_id', $request->term_id)
            ->first();

        if (!$feeStructure) return response()->json(['total' => 0]);

        return response()->json([
            'total'        => $feeStructure->total,
            'tuition_fee'  => $feeStructure->tuition_fee,
            'boarding_fee' => $feeStructure->boarding_fee,
            'activity_fee' => $feeStructure->activity_fee,
            'exam_fee'     => $feeStructure->exam_fee,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'term_id'        => 'required|exists:terms,id',
            'amount_due'     => 'required|numeric|min:0',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required',
            'payment_date'   => 'required|date',
        ]);

        $receiptNumber = 'RCP-' . strtoupper(Str::random(8));
        $balance       = $request->amount_due - $request->amount_paid;

        $payment = FeePayment::create([
            'receipt_number'        => $receiptNumber,
            'student_id'            => $request->student_id,
            'term_id'               => $request->term_id,
            'amount_due'            => $request->amount_due,
            'amount_paid'           => $request->amount_paid,
            'balance'               => max(0, $balance),
            'payment_method'        => $request->payment_method,
            'transaction_reference' => $request->transaction_reference,
            'payment_date'          => $request->payment_date,
            'notes'                 => $request->notes,
            'received_by'           => auth()->id(),
        ]);

        AuditLog::record('fee_payment_created', FeePayment::class, $payment->id);

        return redirect()->route('admin.fee-payments.show', $payment)
            ->with('success', 'Payment recorded. Receipt: ' . $receiptNumber);
    }

    public function show(FeePayment $feePayment)
    {
        $feePayment->load(['student', 'term.academicYear', 'receivedBy']);
        return view('admin.fee-payments.show', compact('feePayment'));
    }

    public function edit(FeePayment $feePayment)
    {
        $students = Student::where('status', 'active')->get();
        $terms    = Term::with('academicYear')->get();
        return view('admin.fee-payments.edit', compact('feePayment', 'students', 'terms'));
    }

    public function update(Request $request, FeePayment $feePayment)
    {
        $feePayment->update($request->all());
        return redirect()->route('admin.fee-payments.show', $feePayment)->with('success', 'Payment updated.');
    }

    public function destroy(FeePayment $feePayment)
    {
        $feePayment->delete();
        return redirect()->route('admin.fee-payments.index')->with('success', 'Payment deleted.');
    }

    public function printReceipt(FeePayment $feePayment)
    {
        $feePayment->load(['student', 'term.academicYear', 'receivedBy']);
        return view('admin.fee-payments.receipt', compact('feePayment'));
    }
}
