<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $timestamp = Carbon::now()->timestamp; // Get current UNIX timestamp

        $user = User::create([
            'first_name' => 'Admin',
            'last_name' => 'Admin',
            'email' => 'rouasoussou@gmail.com',
            'password' => Hash::make('rouass'),
            'date_of_birth' => Carbon::parse('2002-02-21')->format('Y-m-d'),
            'phone_number' => '28095780',
            'role' => 'admin',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        Admin::create([
            'user_id' => $user->id,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }
}
