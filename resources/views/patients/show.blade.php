@extends('layouts.app')
@section('title', $patient->full_name)
@section('page-title', $patient->full_name)
@section('page-subtitle', 'Patient Profile')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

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
