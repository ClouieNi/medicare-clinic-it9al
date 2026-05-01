<?php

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

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('patients', PatientController::class);

Route::resource('doctors', DoctorController::class);
Route::patch('/doctors/{doctor}/status', [DoctorController::class, 'updateStatus'])->name('doctors.status');

Route::resource('appointments', AppointmentController::class);
Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
Route::post('/appointments/{appointment}/resources', [AppointmentController::class, 'addResource'])->name('appointments.resources.add');

Route::resource('rooms', RoomController::class)->except(['show']);

Route::resource('inventory', InventoryController::class)->except(['show']);
Route::post('/inventory/{inventory}/restock', [InventoryController::class, 'restock'])->name('inventory.restock');

Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
Route::get('/billing/create', [BillingController::class, 'create'])->name('billing.create');
Route::post('/billing', [BillingController::class, 'store'])->name('billing.store');
Route::get('/billing/{transaction}', [BillingController::class, 'show'])->name('billing.show');
