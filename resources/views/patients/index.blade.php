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
