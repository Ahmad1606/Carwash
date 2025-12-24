<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'Basic Wash', 'description' => 'Exterior wash', 'price' => 15.00, 'duration_minutes' => 30, 'is_active' => true],
            ['name' => 'Premium Wash', 'description' => 'Exterior + interior wipe', 'price' => 25.00, 'duration_minutes' => 45, 'is_active' => true],
            ['name' => 'Wax', 'description' => 'Wax coating', 'price' => 30.00, 'duration_minutes' => 45, 'is_active' => true],
            ['name' => 'Vacuum', 'description' => 'Interior vacuum', 'price' => 10.00, 'duration_minutes' => 20, 'is_active' => true],
            ['name' => 'Engine Bay Clean', 'description' => 'Light engine bay cleaning', 'price' => 20.00, 'duration_minutes' => 40, 'is_active' => true],
        ];

        foreach ($data as $row) {
            Service::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}
