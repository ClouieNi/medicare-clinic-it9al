@extends('layouts.app')
@section('title', $doctor->full_name)
@section('page-title', $doctor->full_name)
@section('page-subtitle', $doctor->specialization)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="space-y-5">
        <div class="card p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 font-bold text-2xl">
                    {{ strtoupper(substr($doctor->first_name,0,1)) }}
                </div>
                <div>
                    <div class="font-bold text-slate-800 text-lg">{{ $doctor->full_name }}</div>
                    <span class="badge status-{{ strtolower(str_replace(' ','_',$doctor->availability_status)) }} text-xs">{{ $doctor->availability_status }}</span>
                </div>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Specialization</span><span class="font-medium">{{ $doctor->specialization }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">License</span><span class="font-medium">{{ $doctor->license_number }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Phone</span><span class="font-medium">{{ $doctor->phone }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Email</span><span class="font-medium text-xs">{{ $doctor->email ?? '—' }}</span></div>
            </div>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('doctors.edit', $doctor) }}" class="btn-secondary flex-1 justify-center text-xs"><i class="fas fa-edit"></i> Edit</a>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Consultation Rates</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-400">Regular</span><span class="font-semibold">₱{{ number_format($doctor->regular_rate,2) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Specialized</span><span class="font-semibold">₱{{ number_format($doctor->specialized_rate,2) }}</span></div>
            </div>
        </div>

        @if($doctor->clinic_schedule)
        <div class="card p-5">
            <h3 class="font-semibold text-slate-700 mb-3">Clinic Schedule</h3>
            <div class="space-y-1 text-sm">
                @foreach($doctor->clinic_schedule as $day => $time)
                <div class="flex justify-between"><span class="text-slate-400">{{ $day }}</span><span>{{ $time }}</span></div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="lg:col-span-2 space-y-5">
        <div class="card">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-700">Today's Appointments</h2>
            </div>
            <div class="overflow-x-auto">
                @if($todayAppointments->isEmpty())
                <div class="p-10 text-center text-slate-400">No appointments today.</div>
                @else
                <table>
                    <thead><tr><th>Time</th><th>Patient</th><th>Room</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($todayAppointments as $appt)
                        <tr>
                            <td class="font-mono text-xs">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</td>
                            <td>{{ $appt->patient->full_name }}</td>
                            <td class="text-xs">{{ $appt->room?->name ?? '—' }}</td>
                            <td><span class="badge status-{{ strtolower(str_replace(' ','_',$appt->status)) }}">{{ $appt->status }}</span></td>
                            <td><a href="{{ route('appointments.show', $appt) }}" class="text-teal-600 text-xs hover:underline">View</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-700">Upcoming Appointments</h2>
            </div>
            <div class="overflow-x-auto">
                @if($doctor->appointments->isEmpty())
                <div class="p-10 text-center text-slate-400">No upcoming appointments.</div>
                @else
                <table>
                    <thead><tr><th>Date</th><th>Time</th><th>Patient</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach($doctor->appointments as $appt)
                        <tr>
                            <td class="text-xs">{{ $appt->appointment_date->format('M d, Y') }}</td>
                            <td class="font-mono text-xs">{{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}</td>
                            <td>{{ $appt->patient->full_name }}</td>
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
</div>
@endsection
