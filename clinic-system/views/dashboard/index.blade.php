{{-- FILE: resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Clinical overview for {{ now()->format("l, F d Y") }}')

@section('content')

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php
    $statCards = [
        ['label'=>'Total Patients',    'value'=>$stats['total_patients'],    'icon'=>'fa-users',               'color'=>'teal',   'bg'=>'bg-teal-50',   'ic'=>'text-teal-600'],
        ['label'=>'Doctors On Duty',   'value'=>$stats['total_doctors'],     'icon'=>'fa-user-md',             'color'=>'blue',   'bg'=>'bg-blue-50',   'ic'=>'text-blue-600'],
        ['label'=>"Today's Revenue",   'value'=>'₱'.number_format($stats['today_revenue'],2), 'icon'=>'fa-peso-sign', 'color'=>'emerald','bg'=>'bg-emerald-50','ic'=>'text-emerald-600'],
        ['label'=>'Low Stock Alerts',  'value'=>$stats['low_stock_items'],   'icon'=>'fa-triangle-exclamation','color'=>'amber',  'bg'=>'bg-amber-50',  'ic'=>'text-amber-600'],
    ];
    @endphp

    @foreach($statCards as $card)
    <div class="card p-5 flex items-center gap-4">
        <div class="w-11 h-11 {{ $card['bg'] }} rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas {{ $card['icon'] }} {{ $card['ic'] }}"></i>
        </div>
        <div>
            <div class="text-2xl font-bold text-slate-800">{{ $card['value'] }}</div>
            <div class="text-xs text-slate-400 font-medium">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- APPOINTMENT STATUS ROW --}}
<div class="grid grid-cols-5 gap-3 mb-6">
    @php
    $apptCards = [
        ['label'=>'Pending',   'value'=>$stats['pending_appointments'],   'class'=>'status-pending'],
        ['label'=>'Confirmed', 'value'=>$stats['confirmed_appointments'], 'class'=>'status-confirmed'],
        ['label'=>'Ongoing',   'value'=>$stats['ongoing_appointments'],   'class'=>'status-ongoing'],
        ['label'=>'Completed', 'value'=>$stats['completed_today'],        'class'=>'status-completed'],
        ['label'=>'Cancelled', 'value'=>$stats['cancelled_today'],        'class'=>'status-cancelled'],
    ];
    @endphp
    @foreach($apptCards as $a)
    <div class="card p-4 text-center">
        <span class="badge {{ $a['class'] }} mb-2">{{ $a['label'] }}</span>
        <div class="text-3xl font-bold text-slate-800">{{ $a['value'] }}</div>
        <div class="text-xs text-slate-400">Today</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- TODAY'S APPOINTMENTS --}}
    <div class="lg:col-span-2 card">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-700">Today's Schedule</h2>
            <a href="{{ route('appointments.index') }}" class="text-xs text-teal-600 font-medium">View All →</a>
        </div>
        <div class="overflow-x-auto">
            @if($todayAppointments->isEmpty())
                <div class="p-8 text-center text-slate-400">
                    <i class="fas fa-calendar-day text-3xl mb-2"></i>
                    <p class="text-sm">No appointments scheduled for today.</p>
                    <a href="{{ route('appointments.create') }}" class="btn-primary mt-3 text-xs">Book Appointment</a>
                </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($todayAppointments as $appt)
                    <tr>
                        <td class="font-mono text-xs text-slate-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($appt->start_time)->format('h:i A') }}
                        </td>
                        <td class="font-medium text-slate-800">{{ $appt->patient->full_name }}</td>
                        <td class="text-slate-600">{{ $appt->doctor->full_name }}</td>
                        <td class="text-slate-500 text-xs">{{ $appt->room?->name ?? '—' }}</td>
                        <td>
                            <span class="badge status-{{ strtolower(str_replace(' ','_',$appt->status)) }}">
                                {{ $appt->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('appointments.show', $appt) }}" class="text-teal-600 text-xs font-medium hover:underline">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="space-y-5">

        {{-- Low Stock Alerts --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-700">⚠️ Low Stock Alerts</h2>
                <a href="{{ route('inventory.index', ['low_stock'=>1]) }}" class="text-xs text-teal-600 font-medium">View All →</a>
            </div>
            <div class="divide-y divide-slate-50">
                @forelse($lowStockItems as $item)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-medium text-slate-700">{{ $item->item_name }}</div>
                        <div class="text-xs text-slate-400">Min: {{ $item->minimum_stock_level }} {{ $item->unit }}</div>
                    </div>
                    <span class="badge status-cancelled">{{ $item->quantity_in_stock }} {{ $item->unit }}</span>
                </div>
                @empty
                <div class="px-5 py-5 text-center text-slate-400 text-sm">
                    <i class="fas fa-check-circle text-emerald-400 mr-1"></i> All stock levels OK
                </div>
                @endforelse
            </div>
        </div>

        {{-- Doctor Availability --}}
        <div class="card">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-700">Doctor Availability</h2>
            </div>
            <div class="p-5 space-y-2">
                @php
                $avail = [
                    'Available'    => ['count' => $doctorAvailability->get('Available', 0),    'class'=>'status-available'],
                    'On Leave'     => ['count' => $doctorAvailability->get('On Leave', 0),     'class'=>'status-on_leave'],
                    'Fully Booked' => ['count' => $doctorAvailability->get('Fully Booked', 0), 'class'=>'status-fully_booked'],
                ];
                @endphp
                @foreach($avail as $status => $data)
                <div class="flex items-center justify-between">
                    <span class="badge {{ $data['class'] }}">{{ $status }}</span>
                    <span class="text-2xl font-bold text-slate-800">{{ $data['count'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card p-4 space-y-2">
            <h2 class="font-semibold text-slate-700 mb-3">Quick Actions</h2>
            <a href="{{ route('appointments.create') }}" class="btn-primary w-full justify-center">
                <i class="fas fa-plus"></i> New Appointment
            </a>
            <a href="{{ route('patients.create') }}" class="btn-secondary w-full justify-center">
                <i class="fas fa-user-plus"></i> Register Patient
            </a>
            <a href="{{ route('billing.index') }}" class="btn-secondary w-full justify-center">
                <i class="fas fa-file-invoice"></i> Billing Center
            </a>
        </div>
    </div>
</div>
@endsection
