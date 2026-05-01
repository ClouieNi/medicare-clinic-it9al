{{-- ============================================================ --}}
{{-- FILE: resources/views/patients/index.blade.php             --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Patients')
@section('page-title','Patient Directory')
@section('page-subtitle','Manage all registered patients')

@section('content')
<div class="flex items-center justify-between mb-5">
    <form method="GET" class="flex items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or phone…" class="form-input w-64">
        <select name="category" class="form-input w-44">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Search</button>
        @if(request()->anyFilled(['search','category']))
            <a href="{{ route('patients.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
    <a href="{{ route('patients.create') }}" class="btn-primary"><i class="fas fa-user-plus"></i> Register Patient</a>
</div>

<div class="card overflow-hidden">
    <table>
        <thead>
            <tr>
                <th>Patient</th><th>Age / Gender</th><th>Category</th>
                <th>Contact</th><th>Appointments</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $patient)
            <tr>
                <td>
                    <div class="font-semibold text-slate-800">{{ $patient->full_name }}</div>
                    <div class="text-xs text-slate-400">{{ $patient->email ?? '—' }}</div>
                </td>
                <td>{{ $patient->age }} yrs / {{ $patient->gender }}</td>
                <td><span class="badge status-confirmed">{{ $patient->category }}</span></td>
                <td class="text-xs">{{ $patient->phone }}</td>
                <td class="text-center font-bold text-teal-600">{{ $patient->appointments_count }}</td>
                <td class="flex items-center gap-2">
                    <a href="{{ route('patients.show', $patient) }}" class="text-teal-600 text-xs font-medium hover:underline">View</a>
                    <a href="{{ route('patients.edit', $patient) }}" class="text-slate-500 text-xs hover:underline">Edit</a>
                    <form method="POST" action="{{ route('patients.destroy', $patient) }}" onsubmit="return confirm('Archive this patient?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 text-xs hover:underline">Archive</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-10 text-slate-400">No patients found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3">{{ $patients->withQueryString()->links() }}</div>
</div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/patients/create.blade.php             --}}
{{-- ============================================================ --}}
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


{{-- ============================================================ --}}
{{-- FILE: resources/views/patients/edit.blade.php               --}}
{{-- ============================================================ --}}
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


{{-- ============================================================ --}}
{{-- FILE: resources/views/patients/show.blade.php               --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title', $patient->full_name)
@section('page-title', $patient->full_name)
@section('page-subtitle', 'Patient Profile')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Profile Card --}}
    <div class="space-y-5">
        <div class="card p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 font-bold text-2xl">
                    {{ strtoupper(substr($patient->first_name,0,1)) }}
                </div>
                <div>
                    <div class="font-bold text-slate-800 text-lg">{{ $patient->full_name }}</div>
                    <span class="badge status-confirmed text-xs">{{ $patient->category }}</span>
                </div>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Age</span><span class="font-medium">{{ $patient->age }} years old</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Gender</span><span class="font-medium">{{ $patient->gender }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">DOB</span><span class="font-medium">{{ $patient->date_of_birth->format('M d, Y') }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Phone</span><span class="font-medium">{{ $patient->phone }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Email</span><span class="font-medium text-xs">{{ $patient->email ?? '—' }}</span></div>
                <div class="pt-2 border-t"><span class="text-slate-400 text-xs block mb-1">Address</span><span class="text-sm">{{ $patient->address }}</span></div>
            </div>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('patients.edit', $patient) }}" class="btn-secondary flex-1 justify-center text-xs"><i class="fas fa-edit"></i> Edit</a>
                <a href="{{ route('appointments.create', ['patient_id'=>$patient->id]) }}" class="btn-primary flex-1 justify-center text-xs"><i class="fas fa-plus"></i> Book</a>
            </div>
        </div>

        @if($patient->allergies || $patient->medical_notes)
        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Medical Notes</h3>
            @if($patient->allergies)
            <div class="mb-3">
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Allergies</div>
                <div class="text-sm bg-red-50 border border-red-100 text-red-700 rounded-lg px-3 py-2">⚠️ {{ $patient->allergies }}</div>
            </div>
            @endif
            @if($patient->medical_notes)
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Notes</div>
                <p class="text-sm text-slate-600">{{ $patient->medical_notes }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Appointment History --}}
    <div class="lg:col-span-2 card">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-700">Appointment History ({{ $patient->appointments->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            @if($patient->appointments->isEmpty())
            <div class="p-10 text-center text-slate-400">No appointment records yet.</div>
            @else
            <table>
                <thead><tr><th>Date</th><th>Doctor</th><th>Type</th><th>Fee</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($patient->appointments->sortByDesc('appointment_date') as $appt)
                    <tr>
                        <td class="text-xs text-slate-500 whitespace-nowrap">
                            {{ $appt->appointment_date->format('M d, Y') }}<br>
                            <span class="font-mono">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</span>
                        </td>
                        <td>{{ $appt->doctor->full_name }}</td>
                        <td class="text-xs">{{ $appt->consultation_type }}</td>
                        <td class="font-semibold text-slate-700">₱{{ number_format($appt->total_fee, 2) }}</td>
                        <td><span class="badge status-{{ strtolower(str_replace(' ','_',$appt->status)) }}">{{ $appt->status }}</span></td>
                        <td><a href="{{ route('appointments.show', $appt) }}" class="text-teal-600 text-xs hover:underline">View</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
