<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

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
