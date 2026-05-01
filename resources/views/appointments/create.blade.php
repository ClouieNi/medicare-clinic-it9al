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
