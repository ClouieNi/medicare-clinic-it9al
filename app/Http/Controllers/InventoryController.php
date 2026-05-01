<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    private array $categories = ['Gloves', 'Syringes', 'Masks', 'Testing Kits', 'Bandages', 'Medications', 'Equipment', 'Other'];

    public function index(Request $request)
    {
        $query = Inventory::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('low_stock')) {
            $query->whereRaw('quantity_in_stock <= minimum_stock_level');
        }

        $items = $query->orderBy('item_name')->paginate(20);

        return view('inventory.index', compact('items'))
            ->with('categories', $this->categories);
    }

    public function create()
    {
        return view('inventory.create')->with('categories', $this->categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_name'           => 'required|string|max:150',
            'category'            => 'required|in:' . implode(',', $this->categories),
            'quantity_in_stock'   => 'required|integer|min:0',
            'minimum_stock_level' => 'required|integer|min:0',
            'unit'                => 'required|string|max:20',
            'unit_cost'           => 'required|numeric|min:0',
            'expiry_date'         => 'nullable|date|after:today',
            'supplier'            => 'nullable|string|max:150',
        ]);

        $item = Inventory::create($validated);

        return redirect()->route('inventory.index')->with('success', "'{$item->item_name}' added to inventory.");
    }

    public function edit(Inventory $inventory)
    {
        return view('inventory.edit', compact('inventory'))
            ->with('categories', $this->categories);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'item_name'           => 'required|string|max:150',
            'category'            => 'required|in:' . implode(',', $this->categories),
            'quantity_in_stock'   => 'required|integer|min:0',
            'minimum_stock_level' => 'required|integer|min:0',
            'unit'                => 'required|string|max:20',
            'unit_cost'           => 'required|numeric|min:0',
            'expiry_date'         => 'nullable|date',
            'supplier'            => 'nullable|string|max:150',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')->with('success', 'Inventory item updated.');
    }

    public function restock(Request $request, Inventory $inventory)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);
        $inventory->increment('quantity_in_stock', $request->quantity);
        return back()->with('success', "Restocked {$request->quantity} {$inventory->unit} of {$inventory->item_name}.");
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Item removed from inventory.');
    }
}
