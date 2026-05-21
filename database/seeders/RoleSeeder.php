<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);  // [cite: 206]
        Role::create(['name' => 'editor']); // [cite: 207]
        Role::create(['name' => 'viewer']); // [cite: 209]
    }
}
