@extends('layouts.app')
@section('title','Edit Room')
@section('page-title','Edit Treatment Room')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('rooms.update', $room) }}">
    @csrf @method('PUT')
    <div class="card p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="form-label">Room Name *</label>
                <input type="text" name="name" value="{{ old('name', $room->name) }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Type *</label>
                <select name="type" class="form-input" required>
                    @foreach($types as $t)
                        <option value="{{ $t }}" {{ old('type', $room->type)==$t?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Status *</label>
                <select name="status" class="form-input" required>
                    @foreach($statuses as $s)
                        <option value="{{ $s }}" {{ old('status', $room->status)==$s?'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Capacity *</label>
                <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" class="form-input" min="1" required>
            </div>
            <div class="col-span-2">
                <label class="form-label">Description</label>
                <textarea name="description" rows="2" class="form-input">{{ old('description', $room->description) }}</textarea>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            <a href="{{ route('rooms.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
