@extends('layouts.app')
@section('title','Doctors')
@section('page-title','Doctor Manager')
@section('page-subtitle','Manage doctors and their schedules')

@section('content')
<div class="flex flex-wrap items-center gap-3 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <select name="specialization" class="form-input w-48">
            <option value="">All Specializations</option>
            @foreach($specializations as $spec)
                <option value="{{ $spec }}" {{ request('specialization')==$spec?'selected':'' }}>{{ $spec }}</option>
            @endforeach
        </select>
        <select name="status" class="form-input w-40">
            <option value="">All Statuses</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->anyFilled(['specialization','status']))
            <a href="{{ route('doctors.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
    <a href="{{ route('doctors.create') }}" class="btn-primary ml-auto"><i class="fas fa-plus"></i> Add Doctor</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($doctors as $doctor)
    <div class="card p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center text-teal-700 font-bold text-lg">
                {{ strtoupper(substr($doctor->first_name,0,1)) }}
            </div>
            <span class="badge status-{{ strtolower(str_replace(' ','_',$doctor->availability_status)) }}">{{ $doctor->availability_status }}</span>
        </div>
        <h3 class="font-bold text-slate-800 text-lg">{{ $doctor->full_name }}</h3>
        <p class="text-sm text-teal-600 font-medium mb-1">{{ $doctor->specialization }}</p>
        <p class="text-xs text-slate-400 mb-3">License: {{ $doctor->license_number }}</p>

        <div class="text-sm space-y-1 mb-3">
            <div class="flex justify-between"><span class="text-slate-400">Regular Rate</span><span>₱{{ number_format($doctor->regular_rate,2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Specialized Rate</span><span>₱{{ number_format($doctor->specialized_rate,2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Appointments</span><span class="font-semibold text-teal-600">{{ $doctor->appointments_count }}</span></div>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('doctors.show', $doctor) }}" class="btn-secondary flex-1 justify-center text-xs">View</a>
            <a href="{{ route('doctors.edit', $doctor) }}" class="btn-secondary flex-1 justify-center text-xs">Edit</a>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-slate-400">
        <i class="fas fa-user-md text-4xl mb-3 block"></i>
        <p>No doctors found.</p>
    </div>
    @endforelse
</div>

<div class="px-5 py-3">{{ $doctors->withQueryString()->links() }}</div>
@endsection
