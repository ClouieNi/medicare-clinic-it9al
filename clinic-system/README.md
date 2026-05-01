# 🏥 MediCare Clinic Management System
### Laravel MVC Web Application

---

## Tech Stack
- **Framework:** Laravel 10.x
- **Database:** MySQL
- **Frontend:** Blade Templates + Tailwind CSS (via CDN)
- **Auth:** Laravel Breeze (optional)

---

## Quick Setup

```bash
composer create-project laravel/laravel medicare-clinic
cd medicare-clinic
```

Copy all provided files into the project, then:

```bash
php artisan migrate --seed
php artisan serve
```

---

## Project Structure

```
app/
├── Models/
│   ├── Patient.php
│   ├── Doctor.php
│   ├── Appointment.php
│   ├── Room.php
│   ├── Inventory.php
│   └── Transaction.php
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── PatientController.php
│   ├── DoctorController.php
│   ├── AppointmentController.php
│   ├── RoomController.php
│   ├── InventoryController.php
│   └── BillingController.php
database/
├── migrations/
│   ├── create_patients_table.php
│   ├── create_doctors_table.php
│   ├── create_rooms_table.php
│   ├── create_inventories_table.php
│   ├── create_appointments_table.php
│   ├── create_appointment_inventory_table.php (pivot)
│   └── create_transactions_table.php
├── seeders/
│   └── DatabaseSeeder.php
resources/views/
├── layouts/app.blade.php
├── dashboard/index.blade.php
├── patients/{index,create,edit}.blade.php
├── doctors/{index,create,edit}.blade.php
├── appointments/{index,create,edit,show}.blade.php
├── rooms/{index,create,edit}.blade.php
├── inventory/{index,create,edit}.blade.php
└── billing/{index,show}.blade.php
routes/web.php
```
