<?php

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
