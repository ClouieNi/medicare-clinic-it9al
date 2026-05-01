@extends('layouts.app')
@section('title','Receipt '.$transaction->receipt_number)
@section('page-title','Official Receipt')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8" id="receipt">
        <div class="text-center mb-6 border-b pb-6">
            <div class="brand text-3xl text-teal-700 mb-1">MediCare Clinic</div>
            <p class="text-xs text-slate-400">123 Health Avenue, Wellness City · Tel: (02) 8123-4567</p>
            <div class="mt-3">
                <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Official Receipt</div>
                <div class="font-mono font-bold text-xl text-slate-800">{{ $transaction->receipt_number }}</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Patient</div>
                <div class="font-semibold">{{ $transaction->patient->full_name }}</div>
                <div class="text-slate-500 text-xs">{{ $transaction->patient->category }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Appointment</div>
                <div class="font-semibold">{{ $transaction->appointment->doctor->full_name }}</div>
                <div class="text-slate-500 text-xs">{{ $transaction->appointment->appointment_date->format('M d, Y') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Date</div>
                <div>{{ $transaction->created_at->format('M d, Y h:i A') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Method</div>
                <div>{{ $transaction->payment_method }}</div>
            </div>
        </div>

        <div class="border border-slate-200 rounded-lg overflow-hidden mb-6">
            <div class="bg-slate-50 px-4 py-2 text-xs font-bold text-slate-500 uppercase">Services & Charges</div>
            <div class="divide-y divide-slate-100">
                <div class="flex justify-between px-4 py-3 text-sm">
                    <span>{{ $transaction->appointment->consultation_type }}</span>
                    <span>₱{{ number_format($transaction->appointment->base_fee,2) }}</span>
                </div>
                @if($transaction->appointment->additional_charges > 0)
                <div class="flex justify-between px-4 py-3 text-sm">
                    <span>Additional Charges</span>
                    <span>₱{{ number_format($transaction->appointment->additional_charges,2) }}</span>
                </div>
                @endif
                @foreach($transaction->appointment->inventories as $item)
                <div class="flex justify-between px-4 py-2 text-sm text-slate-500">
                    <span>{{ $item->item_name }} × {{ $item->pivot->quantity_used }}</span>
                    <span>₱{{ number_format($item->unit_cost * $item->pivot->quantity_used,2) }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-2 text-sm mb-6">
            <div class="flex justify-between text-slate-500"><span>Subtotal</span><span>₱{{ number_format($transaction->subtotal,2) }}</span></div>
            @if($transaction->discount > 0)
            <div class="flex justify-between text-red-500"><span>Discount ({{ $transaction->discount_type }})</span><span>–₱{{ number_format($transaction->discount,2) }}</span></div>
            @endif
            @if($transaction->tax > 0)
            <div class="flex justify-between text-slate-500"><span>Tax</span><span>₱{{ number_format($transaction->tax,2) }}</span></div>
            @endif
            <div class="flex justify-between font-bold text-lg pt-3 border-t border-slate-200">
                <span>TOTAL</span><span class="text-teal-700">₱{{ number_format($transaction->total_amount,2) }}</span>
            </div>
            <div class="flex justify-between text-slate-500"><span>Amount Paid</span><span>₱{{ number_format($transaction->amount_paid,2) }}</span></div>
            <div class="flex justify-between text-slate-500"><span>Change</span><span>₱{{ number_format($transaction->change_given,2) }}</span></div>
        </div>

        <div class="text-center">
            <span class="badge text-base px-4 py-1 {{ $transaction->payment_status==='Paid'?'status-completed':'status-pending' }}">
                {{ strtoupper($transaction->payment_status) }}
            </span>
            <p class="text-xs text-slate-400 mt-4">Thank you for choosing MediCare Clinic. Get well soon!</p>
        </div>
    </div>

    <div class="flex gap-3 mt-5 justify-center">
        <button onclick="window.print()" class="btn-primary"><i class="fas fa-print"></i> Print Receipt</button>
        <a href="{{ route('billing.index') }}" class="btn-secondary">Back to Billing</a>
    </div>
</div>
@endsection
