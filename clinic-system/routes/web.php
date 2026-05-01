<?php
// FILE: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    PatientController,
    DoctorController,
    AppointmentController,
    RoomController,
    InventoryController,
    BillingController,
};

Route::get('/', fn() => redirect()->route('dashboard'));

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Patients
Route::resource('patients', PatientController::class);

// Doctors
Route::resource('doctors', DoctorController::class);
Route::patch('/doctors/{doctor}/status', [DoctorController::class, 'updateStatus'])->name('doctors.status');

// Appointments
Route::resource('appointments', AppointmentController::class);
Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
Route::post('/appointments/{appointment}/resources', [AppointmentController::class, 'addResource'])->name('appointments.resources.add');

// Rooms (Resource Hub)
Route::resource('rooms', RoomController::class)->except(['show']);

// Inventory (Resource Hub)
Route::resource('inventory', InventoryController::class)->except(['show']);
Route::post('/inventory/{inventory}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');

// Billing
Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
Route::get('/billing/create', [BillingController::class, 'create'])->name('billing.create');
Route::post('/billing', [BillingController::class, 'store'])->name('billing.store');
Route::get('/billing/{transaction}', [BillingController::class, 'show'])->name('billing.show');
