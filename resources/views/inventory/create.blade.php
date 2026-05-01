@extends('layouts.app')
@section('title','Add Inventory Item')
@section('page-title','Add Medical Supply')

@section('content')
<div class="max-w-2xl">
<form method="POST" action="{{ route('inventory.store') }}">
    @csrf
    <div class="card p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="form-label">Item Name *</label>
                <input type="text" name="item_name" value="{{ old('item_name') }}" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Category *</label>
                <select name="category" class="form-input" required>
                    <option value="">Select…</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ old('category')==$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Unit *</label>
                <input type="text" name="unit" value="{{ old('unit','pcs') }}" class="form-input" placeholder="pcs, box, bottle…" required>
            </div>
            <div>
                <label class="form-label">Quantity in Stock *</label>
                <input type="number" name="quantity_in_stock" value="{{ old('quantity_in_stock',0) }}" class="form-input" min="0" required>
            </div>
            <div>
                <label class="form-label">Minimum Stock Level *</label>
                <input type="number" name="minimum_stock_level" value="{{ old('minimum_stock_level',10) }}" class="form-input" min="0" required>
            </div>
            <div>
                <label class="form-label">Unit Cost (₱) *</label>
                <input type="number" name="unit_cost" value="{{ old('unit_cost',0) }}" class="form-input" min="0" step="0.01" required>
            </div>
            <div>
                <label class="form-label">Expiry Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" class="form-input">
            </div>
            <div class="col-span-2">
                <label class="form-label">Supplier</label>
                <input type="text" name="supplier" value="{{ old('supplier') }}" class="form-input">
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Add Item</button>
            <a href="{{ route('inventory.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </div>
</form>
</div>
@endsection
