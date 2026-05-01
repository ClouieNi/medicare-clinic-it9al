@extends('layouts.app')
@section('title','Create Bill')
@section('page-title','Create Bill')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-6 mb-5">
        <h3 class="font-semibold text-slate-700 mb-4">Appointment Summary</h3>
        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
            <div><span class="text-slate-400">Patient:</span> <span class="font-medium">{{ $appointment->patient->full_name }}</span></div>
            <div><span class="text-slate-400">Doctor:</span> <span class="font-medium">{{ $appointment->doctor->full_name }}</span></div>
            <div><span class="text-slate-400">Date:</span> <span>{{ $appointment->appointment_date->format('M d, Y') }}</span></div>
            <div><span class="text-slate-400">Type:</span> <span>{{ $appointment->consultation_type }}</span></div>
        </div>

        <div class="bg-slate-50 rounded-lg p-4 border border-slate-100">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-slate-500">Base Fee ({{ $appointment->consultation_type }})</span>
                <span>₱{{ number_format($appointment->base_fee,2) }}</span>
            </div>
            @if($appointment->additional_charges > 0)
            <div class="flex justify-between text-sm mb-1">
                <span class="text-slate-500">Additional Charges</span>
                <span>₱{{ number_format($appointment->additional_charges,2) }}</span>
            </div>
            @endif
            @foreach($appointment->inventories as $item)
            <div class="flex justify-between text-sm text-slate-500">
                <span>{{ $item->item_name }} × {{ $item->pivot->quantity_used }}</span>
                <span>₱{{ number_format($item->unit_cost * $item->pivot->quantity_used,2) }}</span>
            </div>
            @endforeach
            <div class="flex justify-between font-bold text-lg pt-3 border-t border-slate-200 mt-3">
                <span>Subtotal</span>
                <span class="text-teal-700">₱{{ number_format($appointment->total_fee,2) }}</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('billing.store') }}" id="billingForm">
        @csrf
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

        <div class="card p-6 space-y-5">
            <h3 class="font-semibold text-slate-700 border-b pb-3">Payment Details</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Discount (₱)</label>
                    <input type="number" name="discount" id="discount" value="{{ old('discount', 0) }}" class="form-input" min="0" step="0.01">
                </div>
                <div>
                    <label class="form-label">Discount Type</label>
                    <select name="discount_type" class="form-input">
                        <option value="">None</option>
                        <option value="Senior Citizen" {{ old('discount_type')=='Senior Citizen'?'selected':'' }}>Senior Citizen</option>
                        <option value="PWD" {{ old('discount_type')=='PWD'?'selected':'' }}>PWD</option>
                        <option value="Insurance" {{ old('discount_type')=='Insurance'?'selected':'' }}>Insurance</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Tax (%)</label>
                    <input type="number" name="tax" id="tax" value="{{ old('tax', 0) }}" class="form-input" min="0" max="100" step="0.01">
                </div>
                <div>
                    <label class="form-label">Payment Method *</label>
                    <select name="payment_method" class="form-input" required>
                        <option value="Cash" {{ old('payment_method')=='Cash'?'selected':'' }}>Cash</option>
                        <option value="GCash" {{ old('payment_method')=='GCash'?'selected':'' }}>GCash</option>
                        <option value="Credit Card" {{ old('payment_method')=='Credit Card'?'selected':'' }}>Credit Card</option>
                        <option value="Insurance" {{ old('payment_method')=='Insurance'?'selected':'' }}>Insurance</option>
                        <option value="HMO" {{ old('payment_method')=='HMO'?'selected':'' }}>HMO</option>
                    </select>
                </div>
            </div>

            @php $subtotal = $appointment->total_fee; @endphp
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Amount Paid (₱) *</label>
                    <input type="number" name="amount_paid" id="amountPaid" value="{{ old('amount_paid', $subtotal) }}" class="form-input font-bold text-lg text-teal-700" min="0" step="0.01" required>
                </div>
                <div>
                    <label class="form-label">Calculated Total</label>
                    <div id="calculatedTotal" class="form-input bg-teal-50 font-bold text-teal-800 text-lg">₱{{ number_format($subtotal,2) }}</div>
                </div>
            </div>

            <div>
                <label class="form-label">Notes</label>
                <textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary"><i class="fas fa-file-invoice-dollar"></i> Generate Receipt</button>
                <a href="{{ route('appointments.show', $appointment) }}" class="btn-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const subtotal = {{ $subtotal }};
    const discountInput = document.getElementById('discount');
    const taxInput = document.getElementById('tax');
    const amountPaidInput = document.getElementById('amountPaid');
    const calculatedTotalDiv = document.getElementById('calculatedTotal');

    function calculateTotal() {
        const discount = parseFloat(discountInput.value) || 0;
        const taxRate = parseFloat(taxInput.value) || 0;
        const taxAmount = (subtotal - discount) * (taxRate / 100);
        const total = subtotal - discount + taxAmount;
        calculatedTotalDiv.textContent = '₱' + total.toLocaleString('en-PH', {minimumFractionDigits:2});
    }

    discountInput.addEventListener('input', calculateTotal);
    taxInput.addEventListener('input', calculateTotal);
    calculateTotal();
</script>
@endpush
@endsection
