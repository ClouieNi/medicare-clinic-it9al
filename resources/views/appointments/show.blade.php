@extends('layouts.app')
@section('title','Appointment #'.$appointment->id)
@section('page-title','Appointment Details')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-5">
        <div class="card p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <span class="badge status-{{ strtolower(str_replace(' ','_',$appointment->status)) }} text-sm mb-2">{{ $appointment->status }}</span>
                    <h2 class="font-bold text-slate-800 text-xl">{{ $appointment->patient->full_name }}</h2>
                    <p class="text-sm text-slate-500">{{ $appointment->consultation_type }} with {{ $appointment->doctor->full_name }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('appointments.edit', $appointment) }}" class="btn-secondary text-xs"><i class="fas fa-edit"></i> Edit</a>
                    @if(!$appointment->transaction && $appointment->status !== 'Cancelled')
                    <a href="{{ route('billing.create', ['appointment_id'=>$appointment->id]) }}" class="btn-primary text-xs"><i class="fas fa-file-invoice-dollar"></i> Bill</a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-2 gap-x-8 gap-y-4 text-sm border-t pt-5">
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Date</span>{{ $appointment->appointment_date->format('F d, Y') }}</div>
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Time</span>{{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }} – {{ \Carbon\Carbon::parse($appointment->end_time)->format('h:i A') }}</div>
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Doctor</span>{{ $appointment->doctor->full_name }}</div>
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Specialization</span>{{ $appointment->doctor->specialization }}</div>
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Room</span>{{ $appointment->room?->name ?? 'Not assigned' }}</div>
                <div><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Patient Category</span>{{ $appointment->patient->category }}</div>
                @if($appointment->chief_complaint)
                <div class="col-span-2"><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Chief Complaint</span>{{ $appointment->chief_complaint }}</div>
                @endif
                @if($appointment->notes)
                <div class="col-span-2"><span class="text-slate-400 block text-xs uppercase font-bold mb-0.5">Notes</span>{{ $appointment->notes }}</div>
                @endif
            </div>

            <div class="mt-5 bg-slate-50 rounded-lg p-4 border border-slate-100">
                <h3 class="font-semibold text-slate-700 mb-3">Fee Breakdown</h3>
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Base Fee ({{ $appointment->consultation_type }})</span><span>₱{{ number_format($appointment->base_fee,2) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Additional Charges</span><span>₱{{ number_format($appointment->additional_charges,2) }}</span></div>
                    <div class="flex justify-between font-bold text-lg pt-2 border-t border-slate-200 mt-2">
                        <span>Total</span><span class="text-teal-700">₱{{ number_format($appointment->total_fee,2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-6">
            <h3 class="font-semibold text-slate-700 mb-4">Medical Resources Used</h3>
            @if($appointment->inventories->isNotEmpty())
            <table class="mb-4">
                <thead><tr><th>Item</th><th>Category</th><th>Qty Used</th><th>Unit Cost</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach($appointment->inventories as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td><span class="badge status-confirmed text-xs">{{ $item->category }}</span></td>
                        <td>{{ $item->pivot->quantity_used }} {{ $item->unit }}</td>
                        <td>₱{{ number_format($item->unit_cost,2) }}</td>
                        <td>₱{{ number_format($item->unit_cost * $item->pivot->quantity_used,2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <p class="text-sm text-slate-400 mb-4">No supplies linked yet.</p>
            @endif

            @if($appointment->status !== 'Cancelled' && $appointment->status !== 'Completed')
            <form method="POST" action="{{ route('appointments.resources.add', $appointment) }}" class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <label class="form-label">Add Supply</label>
                    <select name="inventory_id" class="form-input" required>
                        <option value="">Select item…</option>
                        @foreach($availableInventory as $inv)
                            <option value="{{ $inv->id }}">{{ $inv->item_name }} ({{ $inv->quantity_in_stock }} {{ $inv->unit }} available)</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-28">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity_used" class="form-input" min="1" value="1" required>
                </div>
                <button type="submit" class="btn-primary">Add</button>
            </form>
            @endif
        </div>
    </div>

    <div class="space-y-5">
        @if($appointment->status !== 'Cancelled' && $appointment->status !== 'Completed')
        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Update Status</h3>
            <form method="POST" action="{{ route('appointments.status', $appointment) }}">
                @csrf @method('PATCH')
                <div class="space-y-2">
                    @foreach(['Pending','Confirmed','Ongoing','Completed','Cancelled'] as $s)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status" value="{{ $s }}" {{ $appointment->status==$s?'checked':'' }}>
                        <span class="badge status-{{ strtolower(str_replace(' ','_',$s)) }}">{{ $s }}</span>
                    </label>
                    @endforeach
                </div>
                <button type="submit" class="btn-primary w-full justify-center mt-4">Update</button>
            </form>
        </div>
        @endif

        @if($appointment->transaction)
        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Payment Summary</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Receipt #</span><span class="font-mono font-semibold">{{ $appointment->transaction->receipt_number }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Amount Paid</span><span class="font-bold text-emerald-600">₱{{ number_format($appointment->transaction->amount_paid,2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Method</span><span>{{ $appointment->transaction->payment_method }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Status</span>
                    <span class="badge {{ $appointment->transaction->payment_status==='Paid'?'status-completed':'status-pending' }}">{{ $appointment->transaction->payment_status }}</span>
                </div>
            </div>
            <a href="{{ route('billing.show', $appointment->transaction) }}" class="btn-secondary w-full justify-center mt-4 text-xs">View Receipt</a>
        </div>
        @endif

        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Patient Info</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Name</span><span class="font-medium">{{ $appointment->patient->full_name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Age</span><span>{{ $appointment->patient->age }} yrs</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Category</span><span>{{ $appointment->patient->category }}</span></div>
                @if($appointment->patient->allergies)
                <div class="bg-red-50 border border-red-100 text-red-700 text-xs rounded p-2">⚠️ {{ $appointment->patient->allergies }}</div>
                @endif
            </div>
            <a href="{{ route('patients.show', $appointment->patient) }}" class="btn-secondary w-full justify-center mt-4 text-xs">Full Profile</a>
        </div>
    </div>
</div>
@endsection
