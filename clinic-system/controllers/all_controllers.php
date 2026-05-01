<?php
// ============================================================
// FILE: app/Http/Controllers/DashboardController.php
// ============================================================
namespace App\Http\Controllers;

use App\Models\{Appointment, Patient, Doctor, Room, Inventory, Transaction};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $todayAppointments = Appointment::with(['patient', 'doctor', 'room'])
            ->today()
            ->orderBy('start_time')
            ->get();

        $stats = [
            'total_patients'        => Patient::count(),
            'total_doctors'         => Doctor::count(),
            'today_appointments'    => $todayAppointments->count(),
            'pending_appointments'  => Appointment::today()->byStatus('Pending')->count(),
            'confirmed_appointments'=> Appointment::today()->byStatus('Confirmed')->count(),
            'ongoing_appointments'  => Appointment::today()->byStatus('Ongoing')->count(),
            'completed_today'       => Appointment::today()->byStatus('Completed')->count(),
            'cancelled_today'       => Appointment::today()->byStatus('Cancelled')->count(),
            'available_rooms'       => Room::where('status', 'Available')->count(),
            'low_stock_items'       => Inventory::whereRaw('quantity_in_stock <= minimum_stock_level')->count(),
            'today_revenue'         => Transaction::whereDate('created_at', today())->where('payment_status', 'Paid')->sum('total_amount'),
            'monthly_revenue'       => Transaction::whereMonth('created_at', now()->month)->where('payment_status', 'Paid')->sum('total_amount'),
        ];

        $upcomingAppointments = Appointment::with(['patient', 'doctor'])
            ->upcoming()
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        $lowStockItems = Inventory::whereRaw('quantity_in_stock <= minimum_stock_level')
            ->orderBy('quantity_in_stock')
            ->take(5)
            ->get();

        $doctorAvailability = Doctor::select('availability_status', \DB::raw('count(*) as count'))
            ->groupBy('availability_status')
            ->get()
            ->pluck('count', 'availability_status');

        return view('dashboard.index', compact(
            'todayAppointments', 'stats', 'upcomingAppointments',
            'lowStockItems', 'doctorAvailability'
        ));
    }
}

// ============================================================
// FILE: app/Http/Controllers/PatientController.php
// ============================================================
class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::withCount('appointments');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $patients = $query->orderBy('last_name')->paginate(15);
        $categories = ['Regular', 'Senior Citizen', 'PWD', 'Pediatric', 'Emergency'];

        return view('patients.index', compact('patients', 'categories'));
    }

    public function create()
    {
        $categories = ['Regular', 'Senior Citizen', 'PWD', 'Pediatric', 'Emergency'];
        return view('patients.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'              => 'required|string|max:100',
            'last_name'               => 'required|string|max:100',
            'date_of_birth'           => 'required|date|before:today',
            'gender'                  => 'required|in:Male,Female,Other',
            'phone'                   => 'required|string|max:20',
            'email'                   => 'nullable|email|max:255',
            'address'                 => 'required|string',
            'category'                => 'required|in:Regular,Senior Citizen,PWD,Pediatric,Emergency',
            'allergies'               => 'nullable|string',
            'medical_notes'           => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string|max:150',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $patient = Patient::create($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', "Patient {$patient->full_name} registered successfully.");
    }

    public function show(Patient $patient)
    {
        $patient->load(['appointments.doctor', 'appointments.room', 'transactions']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $categories = ['Regular', 'Senior Citizen', 'PWD', 'Pediatric', 'Emergency'];
        return view('patients.edit', compact('patient', 'categories'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name'              => 'required|string|max:100',
            'last_name'               => 'required|string|max:100',
            'date_of_birth'           => 'required|date|before:today',
            'gender'                  => 'required|in:Male,Female,Other',
            'phone'                   => 'required|string|max:20',
            'email'                   => 'nullable|email|max:255',
            'address'                 => 'required|string',
            'category'                => 'required|in:Regular,Senior Citizen,PWD,Pediatric,Emergency',
            'allergies'               => 'nullable|string',
            'medical_notes'           => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string|max:150',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient profile updated.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient record archived.');
    }
}

// ============================================================
// FILE: app/Http/Controllers/DoctorController.php
// ============================================================
class DoctorController extends Controller
{
    private array $specializations = [
        'General Physician', 'Dentist', 'Pediatrician',
        'Dermatologist', 'Cardiologist', 'Orthopedic', 'OB-GYN', 'ENT Specialist'
    ];

    private array $statuses = ['Available', 'On Leave', 'Fully Booked'];

    private array $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    public function index(Request $request)
    {
        $query = Doctor::withCount('appointments');

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        if ($request->filled('status')) {
            $query->where('availability_status', $request->status);
        }

        $doctors = $query->orderBy('last_name')->paginate(12);

        return view('doctors.index', compact('doctors'))
            ->with('specializations', $this->specializations)
            ->with('statuses', $this->statuses);
    }

    public function create()
    {
        return view('doctors.create')
            ->with('specializations', $this->specializations)
            ->with('statuses', $this->statuses)
            ->with('days', $this->days);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'          => 'required|string|max:100',
            'last_name'           => 'required|string|max:100',
            'specialization'      => 'required|string',
            'license_number'      => 'required|string|unique:doctors,license_number',
            'phone'               => 'required|string|max:20',
            'email'               => 'nullable|email|max:255',
            'regular_rate'        => 'required|numeric|min:0',
            'specialized_rate'    => 'required|numeric|min:0',
            'availability_status' => 'required|in:Available,On Leave,Fully Booked',
            'schedule'            => 'nullable|array',
            'schedule.*'          => 'nullable|string',
        ]);

        // Build schedule JSON from day => time-range pairs
        $schedule = [];
        if ($request->filled('schedule')) {
            foreach ($request->schedule as $day => $range) {
                if (!empty($range)) {
                    $schedule[$day] = $range;
                }
            }
        }
        $validated['clinic_schedule'] = $schedule ?: null;
        unset($validated['schedule']);

        $doctor = Doctor::create($validated);

        return redirect()->route('doctors.show', $doctor)
            ->with('success', "{$doctor->full_name} added to the system.");
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['appointments' => fn($q) => $q->upcoming()->with('patient')]);
        $todayAppointments = $doctor->appointments()->today()->with('patient', 'room')->get();
        return view('doctors.show', compact('doctor', 'todayAppointments'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'))
            ->with('specializations', $this->specializations)
            ->with('statuses', $this->statuses)
            ->with('days', $this->days);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'first_name'          => 'required|string|max:100',
            'last_name'           => 'required|string|max:100',
            'specialization'      => 'required|string',
            'license_number'      => 'required|string|unique:doctors,license_number,' . $doctor->id,
            'phone'               => 'required|string|max:20',
            'email'               => 'nullable|email|max:255',
            'regular_rate'        => 'required|numeric|min:0',
            'specialized_rate'    => 'required|numeric|min:0',
            'availability_status' => 'required|in:Available,On Leave,Fully Booked',
            'schedule'            => 'nullable|array',
        ]);

        $schedule = [];
        if ($request->filled('schedule')) {
            foreach ($request->schedule as $day => $range) {
                if (!empty($range)) $schedule[$day] = $range;
            }
        }
        $validated['clinic_schedule'] = $schedule ?: null;
        unset($validated['schedule']);

        $doctor->update($validated);

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor profile updated.');
    }

    public function updateStatus(Request $request, Doctor $doctor)
    {
        $request->validate(['availability_status' => 'required|in:Available,On Leave,Fully Booked']);
        $doctor->update(['availability_status' => $request->availability_status]);
        return back()->with('success', "Status updated to {$request->availability_status}.");
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor record removed.');
    }
}

// ============================================================
// FILE: app/Http/Controllers/AppointmentController.php
// ============================================================
class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor', 'room']);

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        } else {
            $query->whereDate('appointment_date', today());
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->orderBy('start_time')->paginate(20);
        $doctors = Doctor::orderBy('last_name')->get();
        $statuses = ['Pending', 'Confirmed', 'Ongoing', 'Completed', 'Cancelled'];

        return view('appointments.index', compact('appointments', 'doctors', 'statuses'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('last_name')->get();
        $doctors  = Doctor::where('availability_status', 'Available')->orderBy('last_name')->get();
        $rooms    = Room::where('status', 'Available')->get();
        $selectedPatient = $request->filled('patient_id') ? Patient::find($request->patient_id) : null;

        return view('appointments.create', compact('patients', 'doctors', 'rooms', 'selectedPatient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'          => 'required|exists:patients,id',
            'doctor_id'           => 'required|exists:doctors,id',
            'room_id'             => 'nullable|exists:rooms,id',
            'appointment_date'    => 'required|date|after_or_equal:today',
            'start_time'          => 'required|date_format:H:i',
            'end_time'            => 'required|date_format:H:i|after:start_time',
            'consultation_type'   => 'required|in:Regular Checkup,Specialized Consultation',
            'additional_charges'  => 'nullable|numeric|min:0',
            'chief_complaint'     => 'nullable|string|max:500',
            'notes'               => 'nullable|string',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        // Double-booking check
        if ($doctor->isDoubleBooked($validated['appointment_date'], $validated['start_time'], $validated['end_time'])) {
            return back()->withErrors([
                'start_time' => "Dr. {$doctor->full_name} already has an appointment during this time slot."
            ])->withInput();
        }

        // Room availability check
        if (!empty($validated['room_id'])) {
            $room = Room::findOrFail($validated['room_id']);
            if (!$room->isAvailableAt($validated['appointment_date'], $validated['start_time'], $validated['end_time'])) {
                return back()->withErrors(['room_id' => 'This room is already booked at that time.'])->withInput();
            }
        }

        $baseFee = $doctor->getConsultationRate($validated['consultation_type']);
        $additionalCharges = $validated['additional_charges'] ?? 0;

        $appointment = Appointment::create(array_merge($validated, [
            'base_fee'           => $baseFee,
            'additional_charges' => $additionalCharges,
            'total_fee'          => $baseFee + $additionalCharges,
            'status'             => 'Pending',
        ]));

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment booked successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor', 'room', 'inventories', 'transaction']);
        $availableInventory = Inventory::where('quantity_in_stock', '>', 0)->orderBy('item_name')->get();
        return view('appointments.show', compact('appointment', 'availableInventory'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('last_name')->get();
        $doctors  = Doctor::orderBy('last_name')->get();
        $rooms    = Room::get();

        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'rooms'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'patient_id'         => 'required|exists:patients,id',
            'doctor_id'          => 'required|exists:doctors,id',
            'room_id'            => 'nullable|exists:rooms,id',
            'appointment_date'   => 'required|date',
            'start_time'         => 'required|date_format:H:i',
            'end_time'           => 'required|date_format:H:i|after:start_time',
            'consultation_type'  => 'required|in:Regular Checkup,Specialized Consultation',
            'additional_charges' => 'nullable|numeric|min:0',
            'status'             => 'required|in:Pending,Confirmed,Ongoing,Completed,Cancelled',
            'chief_complaint'    => 'nullable|string|max:500',
            'notes'              => 'nullable|string',
            'cancellation_reason'=> 'nullable|string|required_if:status,Cancelled',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if ($doctor->isDoubleBooked(
            $validated['appointment_date'],
            $validated['start_time'],
            $validated['end_time'],
            $appointment->id
        )) {
            return back()->withErrors([
                'start_time' => "Dr. {$doctor->full_name} has a scheduling conflict."
            ])->withInput();
        }

        $baseFee = $doctor->getConsultationRate($validated['consultation_type']);
        $validated['base_fee'] = $baseFee;
        $validated['total_fee'] = $baseFee + ($validated['additional_charges'] ?? 0);

        $appointment->update($validated);

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate(['status' => 'required|in:Pending,Confirmed,Ongoing,Completed,Cancelled']);
        $appointment->update(['status' => $request->status]);
        return back()->with('success', "Appointment status changed to {$request->status}.");
    }

    public function addResource(Request $request, Appointment $appointment)
    {
        $request->validate([
            'inventory_id'  => 'required|exists:inventories,id',
            'quantity_used' => 'required|integer|min:1',
        ]);

        $inventory = Inventory::findOrFail($request->inventory_id);

        if ($inventory->quantity_in_stock < $request->quantity_used) {
            return back()->withErrors(['quantity_used' => "Insufficient stock. Only {$inventory->quantity_in_stock} {$inventory->unit} available."]);
        }

        $appointment->inventories()->attach($inventory->id, ['quantity_used' => $request->quantity_used]);
        $inventory->deductStock($request->quantity_used);

        return back()->with('success', "Resource '{$inventory->item_name}' linked to appointment.");
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment removed.');
    }
}

// ============================================================
// FILE: app/Http/Controllers/RoomController.php
// ============================================================
class RoomController extends Controller
{
    private array $types    = ['Consultation', 'Dental', 'Laboratory', 'Procedure', 'Emergency'];
    private array $statuses = ['Available', 'Occupied', 'Maintenance'];

    public function index()
    {
        $rooms = Room::withCount([
            'appointments' => fn($q) => $q->today()->whereNotIn('status', ['Cancelled', 'Completed'])
        ])->get();

        return view('rooms.index', compact('rooms'))
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function create()
    {
        return view('rooms.create')
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|in:Consultation,Dental,Laboratory,Procedure,Emergency',
            'status'      => 'required|in:Available,Occupied,Maintenance',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
        ]);

        $room = Room::create($validated);

        return redirect()->route('rooms.index')->with('success', "Room '{$room->name}' added.");
    }

    public function edit(Room $room)
    {
        return view('rooms.edit', compact('room'))
            ->with('types', $this->types)
            ->with('statuses', $this->statuses);
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'type'        => 'required|in:Consultation,Dental,Laboratory,Procedure,Emergency',
            'status'      => 'required|in:Available,Occupied,Maintenance',
            'description' => 'nullable|string',
            'capacity'    => 'required|integer|min:1',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', "Room '{$room->name}' updated.");
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Room removed.');
    }
}

// ============================================================
// FILE: app/Http/Controllers/InventoryController.php
// ============================================================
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

// ============================================================
// FILE: app/Http/Controllers/BillingController.php
// ============================================================
class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['patient', 'appointment.doctor']);

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(20);

        $summary = [
            'total_today'   => Transaction::whereDate('created_at', today())->where('payment_status', 'Paid')->sum('total_amount'),
            'total_month'   => Transaction::whereMonth('created_at', now()->month)->where('payment_status', 'Paid')->sum('total_amount'),
            'unpaid_count'  => Transaction::where('payment_status', 'Unpaid')->count(),
            'unpaid_total'  => Transaction::where('payment_status', 'Unpaid')->sum('total_amount'),
        ];

        return view('billing.index', compact('transactions', 'summary'));
    }

    public function create(Request $request)
    {
        $request->validate(['appointment_id' => 'required|exists:appointments,id']);
        $appointment = Appointment::with(['patient', 'doctor', 'inventories'])->findOrFail($request->appointment_id);

        if ($appointment->transaction) {
            return redirect()->route('billing.show', $appointment->transaction)
                ->with('info', 'A bill already exists for this appointment.');
        }

        return view('billing.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'discount'       => 'nullable|numeric|min:0',
            'discount_type'  => 'nullable|string|max:50',
            'tax'            => 'nullable|numeric|min:0|max:100',
            'amount_paid'    => 'required|numeric|min:0',
            'payment_method' => 'required|in:Cash,GCash,Credit Card,Insurance,HMO',
            'notes'          => 'nullable|string',
        ]);

        $appointment = Appointment::with('patient')->findOrFail($validated['appointment_id']);

        $subtotal     = $appointment->total_fee;
        $discount     = $validated['discount'] ?? 0;
        $taxRate      = $validated['tax'] ?? 0;
        $taxAmount    = ($subtotal - $discount) * ($taxRate / 100);
        $totalAmount  = $subtotal - $discount + $taxAmount;
        $amountPaid   = $validated['amount_paid'];
        $change       = max(0, $amountPaid - $totalAmount);
        $paymentStatus = $amountPaid >= $totalAmount ? 'Paid' : ($amountPaid > 0 ? 'Partial' : 'Unpaid');

        $transaction = Transaction::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'receipt_number' => Transaction::generateReceiptNumber(),
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'discount_type'  => $validated['discount_type'] ?? null,
            'tax'            => $taxAmount,
            'total_amount'   => $totalAmount,
            'amount_paid'    => $amountPaid,
            'change_given'   => $change,
            'payment_method' => $validated['payment_method'],
            'payment_status' => $paymentStatus,
            'notes'          => $validated['notes'] ?? null,
        ]);

        // Mark appointment as Completed if paid
        if ($paymentStatus === 'Paid') {
            $appointment->update(['status' => 'Completed']);
        }

        return redirect()->route('billing.show', $transaction)
            ->with('success', "Receipt #{$transaction->receipt_number} generated.");
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['appointment.doctor', 'appointment.room', 'appointment.inventories', 'patient']);
        return view('billing.show', compact('transaction'));
    }
}
