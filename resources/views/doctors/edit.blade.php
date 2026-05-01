@extends('layouts.app')
@section('title','Edit Doctor')
@section('page-title','Edit Doctor Profile')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('doctors.update', $doctor) }}">
    @csrf @method('PUT')
    <div class="card p-6 space-y-5">

        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 font-bold text-lg">
                {{ strtoupper(substr($doctor->first_name,0,1)) }}
            </div>
            <div>
                <div class="font-bold text-slate-800 text-lg">{{ $doctor->full_name }}</div>
                <div class="text-xs text-slate-400">{{ $doctor->specialization }}</div>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3">Personal Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" value="{{ old('first_name', $doctor->first_name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" value="{{ old('last_name', $doctor->last_name) }}" class="form-input" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Specialization *</label>
                <select name="specialization" class="form-input" required>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec }}" {{ old('specialization', $doctor->specialization)==$spec?'selected':'' }}>{{ $spec }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">License Number *</label>
                <input type="text" name="license_number" value="{{ old('license_number', $doctor->license_number) }}" class="form-input" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $doctor->email) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Regular Rate (₱) *</label>
                <input type="number" name="regular_rate" value="{{ old('regular_rate', $doctor->regular_rate) }}" class="form-input" min="0" step="0.01" required>
            </div>
            <div>
                <label class="form-label">Specialized Rate (₱) *</label>
                <input type="number" name="specialized_rate" value="{{ old('specialized_rate', $doctor->specialized_rate) }}" class="form-input" min="0" step="0.01" required>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Schedule & Availability</h3>
        <div>
            <label class="form-label">Availability Status *</label>
            <select name="availability_status" class="form-input" required>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" {{ old('availability_status', $doctor->availability_status)==$s?'selected':'' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Clinic Schedule</label>
            <div class="grid grid-cols-2 gap-3">
                @foreach($days as $day)
                <div class="flex items-center gap-2">
                    <span class="w-8 text-sm text-slate-500">{{ $day }}</span>
                    <input type="text" name="schedule[{{ $day }}]" value="{{ old('schedule.'.$day, $doctor->clinic_schedule[$day] ?? '') }}" class="form-input text-sm" placeholder="e.g. 08:00-17:00">
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="{{ route('doctors.show', $doctor) }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
