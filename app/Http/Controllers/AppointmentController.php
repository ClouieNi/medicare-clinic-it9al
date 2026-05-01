<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, Patient, Doctor, Room, Inventory};
use Illuminate\Http\Request;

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

        if ($doctor->isDoubleBooked($validated['appointment_date'], $validated['start_time'], $validated['end_time'])) {
            return back()->withErrors([
                'start_time' => "Dr. {$doctor->full_name} already has an appointment during this time slot."
            ])->withInput();
        }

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
