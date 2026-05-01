@extends('layouts.app')
@section('title','Treatment Rooms')
@section('page-title','Treatment Rooms')
@section('page-subtitle','Room availability and management')

@section('content')
<div class="flex items-center justify-between mb-5">
    <div class="text-sm text-slate-500">{{ $rooms->count() }} rooms total</div>
    <a href="{{ route('rooms.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Add Room</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($rooms as $room)
    @php
    $statusColor = match($room->status) {
        'Available'   => 'border-emerald-200 bg-emerald-50',
        'Occupied'    => 'border-blue-200 bg-blue-50',
        'Maintenance' => 'border-amber-200 bg-amber-50',
        default       => 'border-slate-200',
    };
    $iconBg = match($room->type) {
        'Dental'      => 'bg-blue-100 text-blue-600',
        'Laboratory'  => 'bg-purple-100 text-purple-600',
        'Procedure'   => 'bg-orange-100 text-orange-600',
        'Emergency'   => 'bg-red-100 text-red-600',
        default       => 'bg-teal-100 text-teal-600',
    };
    $roomIcon = match($room->type) {
        'Dental'      => 'fa-tooth',
        'Laboratory'  => 'fa-flask',
        'Procedure'   => 'fa-syringe',
        'Emergency'   => 'fa-kit-medical',
        default       => 'fa-door-open',
    };
    @endphp
    <div class="card p-5 border-2 {{ $statusColor }}">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 {{ $iconBg }} rounded-lg flex items-center justify-center">
                <i class="fas {{ $roomIcon }}"></i>
            </div>
            <span class="badge status-{{ strtolower(str_replace(' ','_',$room->status)) }}">{{ $room->status }}</span>
        </div>
        <h3 class="font-bold text-slate-800 text-lg">{{ $room->name }}</h3>
        <p class="text-xs text-slate-400 mb-2">{{ $room->type }} · Capacity: {{ $room->capacity }}</p>
        @if($room->description)
        <p class="text-xs text-slate-500 mb-3">{{ $room->description }}</p>
        @endif
        @if($room->appointments_count > 0)
        <div class="text-xs text-blue-600 font-semibold mb-3">
            <i class="fas fa-calendar-check"></i> {{ $room->appointments_count }} active booking(s) today
        </div>
        @endif
        <div class="flex gap-2">
            <a href="{{ route('rooms.edit', $room) }}" class="btn-secondary flex-1 justify-center text-xs">
                <i class="fas fa-edit"></i> Manage
            </a>
            <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Delete this room?')">
                @csrf @method('DELETE')
                <button class="btn-secondary text-red-400 text-xs px-3"><i class="fas fa-trash"></i></button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-slate-400">
        <i class="fas fa-door-open text-4xl mb-3 block"></i>
        <p>No rooms configured yet.</p>
        <a href="{{ route('rooms.create') }}" class="btn-primary mt-3">Add First Room</a>
    </div>
    @endforelse
</div>
@endsection
