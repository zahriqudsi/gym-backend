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
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'admin'
        ]);

        // Membership Plans
        $basic = \App\Models\MembershipPlan::create([
            'name' => 'Basic Plan',
            'duration_days' => 30,
            'price' => 50.00,
            'is_active' => true
        ]);

        $premium = \App\Models\MembershipPlan::create([
            'name' => 'Premium Plan',
            'duration_days' => 90,
            'price' => 120.00,
            'is_active' => true
        ]);

        // Trainers
        $trainerUser = User::create([
            'name' => 'John Trainer',
            'email' => 'trainer@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            'role' => 'trainer'
        ]);

        \App\Models\Trainer::create([
            'user_id' => $trainerUser->id,
            'specialization' => 'Bodybuilding',
            'bio' => 'Experienced bodybuilding coach.',
            'hire_date' => now()
        ]);
    }
}
