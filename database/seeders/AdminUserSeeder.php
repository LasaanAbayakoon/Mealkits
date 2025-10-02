<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create admin user if it doesn't exist
        if (!User::where('email', 'admin@mealkits.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@mealkits.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]);

            $this->command->info('Admin user created: admin@mealkits.com / admin123');
        } else {
            // Update existing user to be admin
            User::where('email', 'admin@mealkits.com')->update(['is_admin' => true]);
            $this->command->info('Admin user already exists, updated admin status');
        }
    }
}
