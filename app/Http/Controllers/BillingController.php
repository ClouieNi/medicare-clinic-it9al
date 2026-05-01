<?php

namespace App\Http\Controllers;

use App\Models\{Transaction, Appointment};
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['patient', 'appointment.doctor']);

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(20);

        $summary = [
            'total_today'   => Transaction::whereDate('created_at', today())->where('payment_status', 'Paid')->sum('total_amount'),
            'total_month'   => Transaction::whereMonth('created_at', now()->month)->where('payment_status', 'Paid')->sum('total_amount'),
            'unpaid_count'  => Transaction::where('payment_status', 'Unpaid')->count(),
            'unpaid_total'  => Transaction::where('payment_status', 'Unpaid')->sum('total_amount'),
        ];

        return view('billing.index', compact('transactions', 'summary'));
    }

    public function create(Request $request)
    {
        $request->validate(['appointment_id' => 'required|exists:appointments,id']);
        $appointment = Appointment::with(['patient', 'doctor', 'inventories'])->findOrFail($request->appointment_id);

        if ($appointment->transaction) {
            return redirect()->route('billing.show', $appointment->transaction)
                ->with('info', 'A bill already exists for this appointment.');
        }

        return view('billing.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'discount'       => 'nullable|numeric|min:0',
            'discount_type'  => 'nullable|string|max:50',
            'tax'            => 'nullable|numeric|min:0|max:100',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:Cash,GCash,Credit Card,Insurance,HMO',
            'notes'          => 'nullable|string',
        ]);

        $appointment = Appointment::with('patient')->findOrFail($validated['appointment_id']);

        $subtotal     = $appointment->total_fee;
        $discount     = $validated['discount'] ?? 0;
        $taxRate      = $validated['tax'] ?? 0;
        $taxAmount    = ($subtotal - $discount) * ($taxRate / 100);
        $totalAmount  = $subtotal - $discount + $taxAmount;
        $amountPaid   = $validated['amount_paid'];
        $change       = max(0, $amountPaid - $totalAmount);
        $paymentStatus = $amountPaid >= $totalAmount ? 'Paid' : ($amountPaid > 0 ? 'Partial' : 'Unpaid');

        $transaction = Transaction::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'receipt_number' => Transaction::generateReceiptNumber(),
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'discount_type'  => $validated['discount_type'] ?? null,
            'tax'            => $taxAmount,
            'total_amount'   => $totalAmount,
            'amount_paid'    => $amountPaid,
            'change_given'   => $change,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paymentStatus,
            'notes'          => $validated['notes'] ?? null,
        ]);

        if ($paymentStatus === 'Paid') {
            $appointment->update(['status' => 'Completed']);
        }

        return redirect()->route('billing.show', $transaction)
            ->with('success', "Receipt #{$transaction->receipt_number} generated.");
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['appointment.doctor', 'appointment.room', 'appointment.inventories', 'patient']);
        return view('billing.show', compact('transaction'));
    }
}
