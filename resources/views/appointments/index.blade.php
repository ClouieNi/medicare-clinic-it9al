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
