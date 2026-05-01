<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\{Patient, Doctor, Room, Inventory};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name'              => 'Admin User',
            'email'             => 'admin@medicare.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password'),
        ]);

        $rooms = [
            ['name'=>'Consultation Room 1','type'=>'Consultation','status'=>'Available','capacity'=>1,'description'=>'General checkup room'],
            ['name'=>'Consultation Room 2','type'=>'Consultation','status'=>'Available','capacity'=>1,'description'=>'General checkup room'],
            ['name'=>'Dental Room',        'type'=>'Dental',       'status'=>'Available','capacity'=>2,'description'=>'Dental procedures'],
            ['name'=>'Laboratory Room',    'type'=>'Laboratory',   'status'=>'Available','capacity'=>3,'description'=>'Blood tests & diagnostics'],
            ['name'=>'Procedure Room A',   'type'=>'Procedure',    'status'=>'Available','capacity'=>2,'description'=>'Minor surgical procedures'],
            ['name'=>'Emergency Bay',      'type'=>'Emergency',    'status'=>'Available','capacity'=>4,'description'=>'Emergency care'],
        ];
        foreach ($rooms as $room) Room::create($room);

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
