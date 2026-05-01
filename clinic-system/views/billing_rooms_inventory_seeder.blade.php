{{-- ============================================================ --}}
{{-- FILE: resources/views/inventory/index.blade.php            --}}
{{-- ============================================================ --}}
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


{{-- ============================================================ --}}
{{-- FILE: resources/views/inventory/create.blade.php            --}}
{{-- ============================================================ --}}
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


{{-- ============================================================ --}}
{{-- FILE: resources/views/rooms/index.blade.php                 --}}
{{-- ============================================================ --}}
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


{{-- ============================================================ --}}
{{-- FILE: resources/views/billing/index.blade.php               --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Billing Center')
@section('page-title','Billing Center')
@section('page-subtitle','Payment records and financial history')

@section('content')
{{-- Summary Cards --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @php $cards = [
        ['label'=>"Today's Revenue",  'value'=>'₱'.number_format($summary['total_today'],2),  'icon'=>'fa-sun',        'bg'=>'bg-emerald-50','ic'=>'text-emerald-600'],
        ['label'=>'Monthly Revenue',  'value'=>'₱'.number_format($summary['total_month'],2),  'icon'=>'fa-chart-line', 'bg'=>'bg-teal-50',   'ic'=>'text-teal-600'],
        ['label'=>'Unpaid Bills',     'value'=>$summary['unpaid_count'],                       'icon'=>'fa-clock',      'bg'=>'bg-amber-50',  'ic'=>'text-amber-600'],
        ['label'=>'Unpaid Amount',    'value'=>'₱'.number_format($summary['unpaid_total'],2),  'icon'=>'fa-exclamation','bg'=>'bg-red-50',    'ic'=>'text-red-600'],
    ]; @endphp
    @foreach($cards as $c)
    <div class="card p-5 flex items-center gap-4">
        <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center">
            <i class="fas {{ $c['icon'] }} {{ $c['ic'] }}"></i>
        </div>
        <div>
            <div class="font-bold text-xl text-slate-800">{{ $c['value'] }}</div>
            <div class="text-xs text-slate-400">{{ $c['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="flex items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-3">
        <select name="status" class="form-input w-36">
            <option value="">All Statuses</option>
            @foreach(['Paid','Partial','Unpaid'] as $s)
                <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input w-36" placeholder="From">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input w-36" placeholder="To">
        <button type="submit" class="btn-primary"><i class="fas fa-filter"></i> Filter</button>
    </form>
</div>

<div class="card overflow-hidden">
    <table>
        <thead><tr><th>Receipt #</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Paid</th><th>Method</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($transactions as $tx)
            <tr>
                <td class="font-mono text-xs font-semibold text-slate-700">{{ $tx->receipt_number }}</td>
                <td>{{ $tx->patient->full_name }}</td>
                <td class="text-xs text-slate-500">{{ $tx->appointment->doctor->full_name }}</td>
                <td class="font-semibold">₱{{ number_format($tx->total_amount,2) }}</td>
                <td class="text-emerald-600 font-semibold">₱{{ number_format($tx->amount_paid,2) }}</td>
                <td class="text-xs">{{ $tx->payment_method }}</td>
                <td>
                    <span class="badge {{ $tx->payment_status==='Paid'?'status-completed':($tx->payment_status==='Partial'?'status-confirmed':'status-cancelled') }}">
                        {{ $tx->payment_status }}
                    </span>
                </td>
                <td><a href="{{ route('billing.show', $tx) }}" class="text-teal-600 text-xs hover:underline">View</a></td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center py-10 text-slate-400">No billing records found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3">{{ $transactions->withQueryString()->links() }}</div>
</div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/billing/show.blade.php (Receipt)      --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('title','Receipt '.$transaction->receipt_number)
@section('page-title','Official Receipt')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8" id="receipt">
        {{-- Header --}}
        <div class="text-center mb-6 border-b pb-6">
            <div class="brand text-3xl text-teal-700 mb-1">MediCare Clinic</div>
            <p class="text-xs text-slate-400">123 Health Avenue, Wellness City · Tel: (02) 8123-4567</p>
            <div class="mt-3">
                <div class="text-xs text-slate-400 uppercase font-bold tracking-wider">Official Receipt</div>
                <div class="font-mono font-bold text-xl text-slate-800">{{ $transaction->receipt_number }}</div>
            </div>
        </div>

        {{-- Patient & Appointment --}}
        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Patient</div>
                <div class="font-semibold">{{ $transaction->patient->full_name }}</div>
                <div class="text-slate-500 text-xs">{{ $transaction->patient->category }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Appointment</div>
                <div class="font-semibold">{{ $transaction->appointment->doctor->full_name }}</div>
                <div class="text-slate-500 text-xs">{{ $transaction->appointment->appointment_date->format('M d, Y') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Date</div>
                <div>{{ $transaction->created_at->format('M d, Y h:i A') }}</div>
            </div>
            <div>
                <div class="text-xs text-slate-400 uppercase font-bold mb-1">Payment Method</div>
                <div>{{ $transaction->payment_method }}</div>
            </div>
        </div>

        {{-- Charges --}}
        <div class="border border-slate-200 rounded-lg overflow-hidden mb-6">
            <div class="bg-slate-50 px-4 py-2 text-xs font-bold text-slate-500 uppercase">Services & Charges</div>
            <div class="divide-y divide-slate-100">
                <div class="flex justify-between px-4 py-3 text-sm">
                    <span>{{ $transaction->appointment->consultation_type }}</span>
                    <span>₱{{ number_format($transaction->appointment->base_fee,2) }}</span>
                </div>
                @if($transaction->appointment->additional_charges > 0)
                <div class="flex justify-between px-4 py-3 text-sm">
                    <span>Additional Charges</span>
                    <span>₱{{ number_format($transaction->appointment->additional_charges,2) }}</span>
                </div>
                @endif
                @foreach($transaction->appointment->inventories as $item)
                <div class="flex justify-between px-4 py-2 text-sm text-slate-500">
                    <span>{{ $item->item_name }} × {{ $item->pivot->quantity_used }}</span>
                    <span>₱{{ number_format($item->unit_cost * $item->pivot->quantity_used,2) }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Totals --}}
        <div class="space-y-2 text-sm mb-6">
            <div class="flex justify-between text-slate-500"><span>Subtotal</span><span>₱{{ number_format($transaction->subtotal,2) }}</span></div>
            @if($transaction->discount > 0)
            <div class="flex justify-between text-red-500"><span>Discount ({{ $transaction->discount_type }})</span><span>–₱{{ number_format($transaction->discount,2) }}</span></div>
            @endif
            @if($transaction->tax > 0)
            <div class="flex justify-between text-slate-500"><span>Tax</span><span>₱{{ number_format($transaction->tax,2) }}</span></div>
            @endif
            <div class="flex justify-between font-bold text-lg pt-3 border-t border-slate-200">
                <span>TOTAL</span><span class="text-teal-700">₱{{ number_format($transaction->total_amount,2) }}</span>
            </div>
            <div class="flex justify-between text-slate-500"><span>Amount Paid</span><span>₱{{ number_format($transaction->amount_paid,2) }}</span></div>
            <div class="flex justify-between text-slate-500"><span>Change</span><span>₱{{ number_format($transaction->change_given,2) }}</span></div>
        </div>

        <div class="text-center">
            <span class="badge text-base px-4 py-1 {{ $transaction->payment_status==='Paid'?'status-completed':'status-pending' }}">
                {{ strtoupper($transaction->payment_status) }}
            </span>
            <p class="text-xs text-slate-400 mt-4">Thank you for choosing MediCare Clinic. Get well soon!</p>
        </div>
    </div>

    <div class="flex gap-3 mt-5 justify-center">
        <button onclick="window.print()" class="btn-primary"><i class="fas fa-print"></i> Print Receipt</button>
        <a href="{{ route('billing.index') }}" class="btn-secondary">Back to Billing</a>
    </div>
</div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: database/seeders/DatabaseSeeder.php                   --}}
{{-- ============================================================ --}}
<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Patient, Doctor, Room, Inventory};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Rooms
        $rooms = [
            ['name'=>'Consultation Room 1','type'=>'Consultation','status'=>'Available','capacity'=>1,'description'=>'General checkup room'],
            ['name'=>'Consultation Room 2','type'=>'Consultation','status'=>'Available','capacity'=>1,'description'=>'General checkup room'],
            ['name'=>'Dental Room',        'type'=>'Dental',       'status'=>'Available','capacity'=>2,'description'=>'Dental procedures'],
            ['name'=>'Laboratory Room',    'type'=>'Laboratory',   'status'=>'Available','capacity'=>3,'description'=>'Blood tests & diagnostics'],
            ['name'=>'Procedure Room A',   'type'=>'Procedure',    'status'=>'Available','capacity'=>2,'description'=>'Minor surgical procedures'],
            ['name'=>'Emergency Bay',      'type'=>'Emergency',    'status'=>'Available','capacity'=>4,'description'=>'Emergency care'],
        ];
        foreach ($rooms as $room) Room::create($room);

        // Doctors
        $doctors = [
            ['first_name'=>'Maria','last_name'=>'Santos','specialization'=>'General Physician',
             'license_number'=>'GP-001','phone'=>'09171234001','regular_rate'=>600,'specialized_rate'=>1200,'availability_status'=>'Available'],
            ['first_name'=>'Jose','last_name'=>'Reyes','specialization'=>'Dentist',
             'license_number'=>'DN-002','phone'=>'09171234002','regular_rate'=>800,'specialized_rate'=>2000,'availability_status'=>'Available'],
            ['first_name'=>'Ana','last_name'=>'Cruz','specialization'=>'Pediatrician',
             'license_number'=>'PD-003','phone'=>'09171234003','regular_rate'=>700,'specialized_rate'=>1500,'availability_status'=>'Available'],
            ['first_name'=>'Roberto','last_name'=>'Lim','specialization'=>'Dermatologist',
             'license_number'=>'DR-004','phone'=>'09171234004','regular_rate'=>900,'specialized_rate'=>2500,'availability_status'=>'On Leave'],
        ];
        foreach ($doctors as $d) Doctor::create($d);

        // Patients
        $patients = [
            ['first_name'=>'Juan','last_name'=>'dela Cruz','date_of_birth'=>'1985-03-15','gender'=>'Male',
             'phone'=>'09181234001','address'=>'123 Rizal St, Manila','category'=>'Regular'],
            ['first_name'=>'Maria','last_name'=>'Reyes','date_of_birth'=>'1960-07-22','gender'=>'Female',
             'phone'=>'09181234002','address'=>'456 Mabini Ave, Quezon City','category'=>'Senior Citizen',
             'allergies'=>'Penicillin'],
            ['first_name'=>'Pedro','last_name'=>'Santos','date_of_birth'=>'2018-11-01','gender'=>'Male',
             'phone'=>'09181234003','address'=>'789 Bonifacio Rd, Pasig','category'=>'Pediatric'],
        ];
        foreach ($patients as $p) Patient::create($p);

        // Inventory
        $inventory = [
            ['item_name'=>'Latex Gloves (S)','category'=>'Gloves','quantity_in_stock'=>500,'minimum_stock_level'=>100,'unit'=>'pcs','unit_cost'=>5,'supplier'=>'MedSupply PH'],
            ['item_name'=>'Latex Gloves (M)','category'=>'Gloves','quantity_in_stock'=>8,  'minimum_stock_level'=>100,'unit'=>'pcs','unit_cost'=>5,'supplier'=>'MedSupply PH'],
            ['item_name'=>'Disposable Syringes 5ml','category'=>'Syringes','quantity_in_stock'=>200,'minimum_stock_level'=>50,'unit'=>'pcs','unit_cost'=>12,'supplier'=>'BioMed'],
            ['item_name'=>'Surgical Masks','category'=>'Masks','quantity_in_stock'=>150,'minimum_stock_level'=>50,'unit'=>'pcs','unit_cost'=>8,'supplier'=>'SafeGuard'],
            ['item_name'=>'Blood Glucose Test Kit','category'=>'Testing Kits','quantity_in_stock'=>30,'minimum_stock_level'=>20,'unit'=>'pcs','unit_cost'=>85,'supplier'=>'LabPro','expiry_date'=>now()->addMonths(6)],
            ['item_name'=>'Sterile Bandages','category'=>'Bandages','quantity_in_stock'=>5,'minimum_stock_level'=>20,'unit'=>'rolls','unit_cost'=>25,'supplier'=>'MedSupply PH'],
        ];
        foreach ($inventory as $i) Inventory::create($i);
    }
}
