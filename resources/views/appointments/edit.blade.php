@extends('layouts.app')
@section('title','Edit Appointment')
@section('page-title','Edit Appointment')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('appointments.update', $appointment) }}">
    @csrf @method('PUT')
    <div class="card p-6 space-y-5">

        <h3 class="font-semibold text-slate-700 border-b pb-3">Patient & Doctor</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Patient *</label>
                <select name="patient_id" class="form-input" required>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}" {{ old('patient_id', $appointment->patient_id)==$p->id?'selected':'' }}>
                            {{ $p->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Doctor *</label>
                <select name="doctor_id" class="form-input" required>
                    @foreach($doctors as $d)
                        <option value="{{ $d->id }}" {{ old('doctor_id', $appointment->doctor_id)==$d->id?'selected':'' }}>
                            {{ $d->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Schedule</h3>
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="form-label">Date *</label>
                <input type="date" name="appointment_date" value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Start Time *</label>
                <input type="time" name="start_time" value="{{ old('start_time', $appointment->start_time) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">End Time *</label>
                <input type="time" name="end_time" value="{{ old('end_time', $appointment->end_time) }}" class="form-input" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Treatment Room</label>
                <select name="room_id" class="form-input">
                    <option value="">No room assigned</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id', $appointment->room_id)==$room->id?'selected':'' }}>
                            {{ $room->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Consultation Type *</label>
                <select name="consultation_type" class="form-input" required>
                    <option value="Regular Checkup" {{ old('consultation_type', $appointment->consultation_type)=='Regular Checkup'?'selected':'' }}>Regular Checkup</option>
                    <option value="Specialized Consultation" {{ old('consultation_type', $appointment->consultation_type)=='Specialized Consultation'?'selected':'' }}>Specialized Consultation</option>
                </select>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Status & Notes</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Status *</label>
                <select name="status" class="form-input" required>
                    @foreach(['Pending','Confirmed','Ongoing','Completed','Cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $appointment->status)==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Additional Charges (₱)</label>
                <input type="number" name="additional_charges" value="{{ old('additional_charges', $appointment->additional_charges) }}" class="form-input" min="0" step="0.01">
            </div>
        </div>
        <div>
            <label class="form-label">Chief Complaint</label>
            <input type="text" name="chief_complaint" value="{{ old('chief_complaint', $appointment->chief_complaint) }}" class="form-input">
        </div>
        <div>
            <label class="form-label">Notes</label>
            <textarea name="notes" rows="2" class="form-input">{{ old('notes', $appointment->notes) }}</textarea>
        </div>
        @if($appointment->status == 'Cancelled' || old('status') == 'Cancelled')
        <div>
            <label class="form-label">Cancellation Reason</label>
            <input type="text" name="cancellation_reason" value="{{ old('cancellation_reason', $appointment->cancellation_reason) }}" class="form-input">
        </div>
        @endif

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="{{ route('appointments.show', $appointment) }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
