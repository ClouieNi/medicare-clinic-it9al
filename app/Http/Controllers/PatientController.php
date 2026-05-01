<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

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
