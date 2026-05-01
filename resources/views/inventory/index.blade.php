@extends('layouts.app')
@section('title','Medical Supplies')
@section('page-title','Medical Supply Inventory')
@section('page-subtitle','Track and manage clinic supplies')

@section('content')
<div class="flex items-center justify-between mb-5">
    <form method="GET" class="flex items-center gap-3">
        <select name="category" class="form-input w-44">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="low_stock" value="1" {{ request('low_stock')?'checked':'' }}>
            Low Stock Only
        </label>
        <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
        @if(request()->anyFilled(['category','low_stock']))
            <a href="{{ route('inventory.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
    <a href="{{ route('inventory.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Add Item</a>
</div>

<div class="card overflow-hidden">
    <table>
        <thead>
            <tr><th>Item</th><th>Category</th><th>In Stock</th><th>Min Level</th><th>Unit Cost</th><th>Expiry</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            @php $low = $item->quantity_in_stock <= $item->minimum_stock_level; @endphp
            <tr class="{{ $low ? 'bg-amber-50' : '' }}">
                <td>
                    <div class="font-semibold text-slate-800">{{ $item->item_name }}</div>
                    <div class="text-xs text-slate-400">{{ $item->supplier ?? 'No supplier' }}</div>
                </td>
                <td><span class="badge status-confirmed text-xs">{{ $item->category }}</span></td>
                <td class="font-bold {{ $low ? 'text-red-600' : 'text-slate-800' }}">
                    {{ $item->quantity_in_stock }} <span class="text-xs font-normal text-slate-400">{{ $item->unit }}</span>
                </td>
                <td class="text-slate-500">{{ $item->minimum_stock_level }} {{ $item->unit }}</td>
                <td>₱{{ number_format($item->unit_cost,2) }}</td>
                <td class="text-xs {{ $item->is_expiring_soon ? 'text-orange-500 font-semibold' : 'text-slate-500' }}">
                    {{ $item->expiry_date?->format('M d, Y') ?? '—' }}
                </td>
                <td>
                    @if($low)
                        <span class="badge status-cancelled">Low Stock</span>
                    @else
                        <span class="badge status-available">OK</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('inventory.edit', $item) }}" class="text-teal-600 text-xs font-medium hover:underline">Edit</a>
                        <button onclick="document.getElementById('restock-{{ $item->id }}').classList.toggle('hidden')" class="text-slate-400 text-xs hover:underline">Restock</button>
                        <form method="POST" action="{{ route('inventory.destroy', $item) }}" onsubmit="return confirm('Delete this item?')">
                            @csrf @method('DELETE')
                            <button class="text-red-400 text-xs hover:underline">Del</button>
                        </form>
                    </div>
                    <form id="restock-{{ $item->id }}" method="POST" action="{{ route('inventory.restock', $item) }}" class="hidden mt-2 flex items-center gap-1">
                        @csrf
                        <input type="number" name="quantity" min="1" value="10" class="form-input w-20 text-xs py-1">
                        <button type="submit" class="btn-primary text-xs py-1 px-2">+ Add</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-slate-400">No inventory items found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3">{{ $items->withQueryString()->links() }}</div>
</div>
@endsection
