<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'login' => 'Admin26',
            'full_name' => 'Администратор системы',
            'phone' => '+7 (999) 000-00-00',
            'email' => 'admin@konferencii.rf',
            'password' => Hash::make('Demo20'),
            'is_admin' => true,
        ]);
    }
}