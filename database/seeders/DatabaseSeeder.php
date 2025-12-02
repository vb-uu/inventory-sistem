<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder untuk role
        $adminRole = \App\Models\Role::create(['name' => 'admin']);
        $gudangRole = \App\Models\Role::create(['name' => 'gudang']);
        $kasirRole = \App\Models\Role::create(['name' => 'kasir']);

        // Seeder untuk user sesuai role
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role_id' => $adminRole->id,
        ]);
        \App\Models\User::create([
            'name' => 'Gudang User',
            'email' => 'gudang@example.com',
            'password' => bcrypt('gudang123'),
            'role_id' => $gudangRole->id,
        ]);
        \App\Models\User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@example.com',
            'password' => bcrypt('kasir123'),
            'role_id' => $kasirRole->id,
        ]);
    }
}
