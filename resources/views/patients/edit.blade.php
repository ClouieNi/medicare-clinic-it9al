@extends('layouts.app')
@section('title','Edit Patient')
@section('page-title','Edit Patient Profile')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('patients.update', $patient) }}">
    @csrf @method('PUT')
    <div class="card p-6 space-y-5">

        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 font-bold text-lg">
                {{ strtoupper(substr($patient->first_name,0,1)) }}
            </div>
            <div>
                <div class="font-bold text-slate-800 text-lg">{{ $patient->full_name }}</div>
                <div class="text-xs text-slate-400">Patient ID #{{ $patient->id }}</div>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3">Personal Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" value="{{ old('first_name', $patient->first_name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" value="{{ old('last_name', $patient->last_name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth->format('Y-m-d')) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-input" required>
                    @foreach(['Male','Female','Other'] as $g)
                        <option value="{{ $g }}" {{ old('gender',$patient->gender)==$g?'selected':'' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="form-input">
            </div>
            <div class="col-span-2">
                <label class="form-label">Address *</label>
                <textarea name="address" rows="2" class="form-input">{{ old('address', $patient->address) }}</textarea>
            </div>
            <div>
                <label class="form-label">Category *</label>
                <select name="category" class="form-input" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category',$patient->category)==$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Known Allergies</label>
                <input type="text" name="allergies" value="{{ old('allergies', $patient->allergies) }}" class="form-input">
            </div>
            <div class="col-span-2">
                <label class="form-label">Medical Notes</label>
                <textarea name="medical_notes" rows="2" class="form-input">{{ old('medical_notes', $patient->medical_notes) }}</textarea>
            </div>
            <div>
                <label class="form-label">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Emergency Contact Phone</label>
                <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}" class="form-input">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="{{ route('patients.show', $patient) }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
