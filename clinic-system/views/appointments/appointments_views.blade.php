{{-- ============================================================ --}}
{{-- FILE: resources/views/appointments/index.blade.php         --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Appointments')
@section('page-title','Appointment Desk')
@section('page-subtitle','Schedule and manage patient appointments')

@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="date" name="date" value="{{ request('date', today()->format('Y-m-d')) }}" class="form-input w-40">
        <select name="doctor_id" class="form-input w-48">
            <option value="">All Doctors</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc->id }}" {{ request('doctor_id')==$doc->id?'selected':'' }}>{{ $doc->full_name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-input w-36">
            <option value="">All Statuses</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->anyFilled(['date','doctor_id','status']))
            <a href="{{ route('appointments.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
    <a href="{{ route('appointments.create') }}" class="btn-primary ml-auto"><i class="fas fa-plus"></i> Book Appointment</a>
</div>

<div class="card overflow-hidden">
    <table>
        <thead>
            <tr><th>Time Slot</th><th>Patient</th><th>Doctor</th><th>Type</th><th>Room</th><th>Fee</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($appointments as $appt)
            <tr>
                <td class="whitespace-nowrap">
                    <div class="font-mono text-xs font-semibold text-slate-700">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</div>
                    <div class="text-xs text-slate-400">{{ $appt->appointment_date->format('M d') }} · {{ \Carbon\Carbon::parse($appt->end_time)->format('h:i A') }}</div>
                </td>
                <td class="font-medium text-slate-800">{{ $appt->patient->full_name }}</td>
                <td>
                    <div class="text-sm text-slate-700">{{ $appt->doctor->full_name }}</div>
                    <div class="text-xs text-slate-400">{{ $appt->doctor->specialization }}</div>
                </td>
                <td class="text-xs text-slate-500">{{ $appt->consultation_type }}</td>
                <td class="text-xs text-slate-500">{{ $appt->room?->name ?? '—' }}</td>
                <td class="font-semibold text-slate-800">₱{{ number_format($appt->total_fee,2) }}</td>
                <td>
                    <span class="badge status-{{ strtolower(str_replace(' ','_',$appt->status)) }}">{{ $appt->status }}</span>
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('appointments.show', $appt) }}" class="text-teal-600 text-xs font-medium hover:underline">View</a>
                        <a href="{{ route('appointments.edit', $appt) }}" class="text-slate-400 text-xs hover:underline">Edit</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-slate-400">No appointments found for the selected filters.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3">{{ $appointments->withQueryString()->links() }}</div>
</div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/appointments/create.blade.php         --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Book Appointment')
@section('page-title','Book New Appointment')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('appointments.store') }}" id="apptForm">
    @csrf
    <div class="card p-6 space-y-5">

        <h3 class="font-semibold text-slate-700 border-b pb-3">Patient & Doctor</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Patient *</label>
                <select name="patient_id" class="form-input" required>
                    <option value="">Select patient…</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}" {{ (old('patient_id', $selectedPatient?->id)==$p->id)?'selected':'' }}>
                            {{ $p->full_name }} ({{ $p->phone }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Doctor *</label>
                <select name="doctor_id" class="form-input" required id="doctorSelect">
                    <option value="">Select doctor…</option>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}"
                            data-regular="{{ $d->regular_rate }}"
                            data-specialized="{{ $d->specialized_rate }}"
                            {{ old('doctor_id')==$d->id?'selected':'' }}>
                            {{ $d->full_name }} ({{ $d->specialization }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Schedule</h3>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="form-label">Date *</label>
                <input type="date" name="appointment_date" value="{{ old('appointment_date', today()->format('Y-m-d')) }}" class="form-input" required min="{{ today()->format('Y-m-d') }}">
            </div>
            <div>
                <label class="form-label">Start Time *</label>
                <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-input" required id="startTime">
            </div>
            <div>
                <label class="form-label">End Time *</label>
                <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-input" required id="endTime">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Treatment Room</label>
                <select name="room_id" class="form-input">
                    <option value="">No room assigned</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id')==$room->id?'selected':'' }}>
                            {{ $room->name }} ({{ $room->type }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Consultation Type *</label>
                <select name="consultation_type" class="form-input" required id="consultType">
                    <option value="Regular Checkup" {{ old('consultation_type')=='Regular Checkup'?'selected':'' }}>Regular Checkup</option>
                    <option value="Specialized Consultation" {{ old('consultation_type')=='Specialized Consultation'?'selected':'' }}>Specialized Consultation</option>
                </select>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Fees & Notes</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Base Consultation Fee</label>
                <div id="feeDisplay" class="form-input bg-slate-50 font-semibold text-teal-700">₱ —</div>
            </div>
            <div>
                <label class="form-label">Additional Charges (₱)</label>
                <input type="number" name="additional_charges" value="{{ old('additional_charges', 0) }}" class="form-input" min="0" step="0.01" id="additionalCharges">
            </div>
            <div class="col-span-2">
                <label class="form-label">Estimated Total</label>
                <div id="totalDisplay" class="form-input bg-teal-50 font-bold text-teal-800 text-lg">₱ —</div>
            </div>
        </div>
        <div>
            <label class="form-label">Chief Complaint</label>
            <input type="text" name="chief_complaint" value="{{ old('chief_complaint') }}" class="form-input" placeholder="Reason for visit…">
        </div>
        <div>
            <label class="form-label">Additional Notes</label>
            <textarea name="notes" rows="2" class="form-input">{{ old('notes') }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-calendar-check"></i> Book Appointment</button>
            <a href="{{ route('appointments.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>

@push('scripts')
<script>
    const doctorSelect = document.getElementById('doctorSelect');
    const consultType  = document.getElementById('consultType');
    const feeDisplay   = document.getElementById('feeDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const additionalCharges = document.getElementById('additionalCharges');

    function updateFees() {
        const opt = doctorSelect.options[doctorSelect.selectedIndex];
        if (!opt.value) { feeDisplay.textContent = '₱ —'; totalDisplay.textContent = '₱ —'; return; }
        const type = consultType.value;
        const base = type === 'Specialized Consultation' ? parseFloat(opt.dataset.specialized) : parseFloat(opt.dataset.regular);
        const add  = parseFloat(additionalCharges.value) || 0;
        feeDisplay.textContent  = '₱ ' + base.toLocaleString('en-PH', {minimumFractionDigits:2});
        totalDisplay.textContent = '₱ ' + (base + add).toLocaleString('en-PH', {minimumFractionDigits:2});
    }

    // Auto-set end time to +30 min
    document.getElementById('startTime').addEventListener('change', function() {
        const [h, m] = this.value.split(':').map(Number);
        const end = new Date(0, 0, 0, h, m + 30);
        document.getElementById('endTime').value = end.toTimeString().slice(0,5);
    });

    doctorSelect.addEventListener('change', updateFees);
    consultType.addEventListener('change', updateFees);
    additionalCharges.addEventListener('input', updateFees);
    updateFees();
</script>
@endpush
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/appointments/show.blade.php           --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Appointment #'.$appointment->id)
@section('page-title','Appointment Details')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main info --}}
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

            {{-- Fee breakdown --}}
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

        {{-- Resources Used --}}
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

    {{-- Right panel --}}
    <div class="space-y-5">
        {{-- Update Status --}}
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

        {{-- Transaction Summary --}}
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

        {{-- Patient quick info --}}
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
