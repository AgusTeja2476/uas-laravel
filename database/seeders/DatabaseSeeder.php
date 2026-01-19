<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        Product::insert([
            ['name' => 'Laptop Asus', 'price' => 8000000],
            ['name' => 'Mouse Logitech', 'price' => 250000],
            ['name' => 'Keyboard Mechanical', 'price' => 600000],
            ['name' => 'Monitor Samsung', 'price' => 1500000],
            ['name' => 'Printer Canon', 'price' => 1200000],
            ['name'=> 'Headset Razer', 'price' => 750000],
            ['name' => 'Webcam Logitech', 'price' => 500000],
            ['name' => 'External Hard Drive', 'price' => 900000],
            ['name' => 'USB Flash Drive', 'price' => 150000],
            ['name' => 'Router TP-Link', 'price' => 400000]
        ]);

        Customer::insert([
            ['name' => 'Teja', 'phone' => '08123456789'],
            ['name' => 'Grendi', 'phone' => '08987654321'],
            ['name' => 'Elga', 'phone' => '08211234567'],
            ['name' => 'Dinda', 'phone' => '08566778899'],
            ['name' => 'Ika', 'phone' => '08199887766'],
            ['name' => 'Ledy', 'phone' => '08334445555'],
            ['name' => 'Rizky', 'phone' => '08776655443'],
            ['name' => 'Eva', 'phone' => '08445566778'],
            ['name' => 'Adit', 'phone' => '08667788990'],
            ['name' => 'Odhi', 'phone' => '08889990011']
        ]);
    }
}