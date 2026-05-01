@extends('layouts.app')
@section('title','Register Patient')
@section('page-title','Register New Patient')

@section('content')
<div class="max-w-3xl">
<form method="POST" action="{{ route('patients.store') }}">
    @csrf
    <div class="card p-6 space-y-5">

        <h3 class="font-semibold text-slate-700 border-b pb-3">Personal Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-input" required>
                    <option value="">Select…</option>
                    @foreach(['Male','Female','Other'] as $g)
                        <option value="{{ $g }}" {{ old('gender')==$g?'selected':'' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Contact Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Phone Number *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input">
            </div>
            <div class="col-span-2">
                <label class="form-label">Address *</label>
                <textarea name="address" rows="2" class="form-input">{{ old('address') }}</textarea>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Medical Information</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Patient Category *</label>
                <select name="category" class="form-input" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category')==$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Known Allergies</label>
                <input type="text" name="allergies" value="{{ old('allergies') }}" class="form-input" placeholder="e.g. Penicillin, Aspirin">
            </div>
            <div class="col-span-2">
                <label class="form-label">Special Medical Notes</label>
                <textarea name="medical_notes" rows="2" class="form-input" placeholder="Pre-existing conditions, current medications…">{{ old('medical_notes') }}</textarea>
            </div>
        </div>

        <h3 class="font-semibold text-slate-700 border-b pb-3 pt-2">Emergency Contact</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="form-label">Contact Name</label>
                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Contact Phone</label>
                <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone') }}" class="form-input">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Register Patient</button>
            <a href="{{ route('patients.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
