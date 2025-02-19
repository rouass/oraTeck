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
        $timestamp = Carbon::now()->timestamp;

        $user = User::create([
            'first_name' => env('ADMIN_FIRST_NAME'),
            'last_name' => env('ADMIN_LAST_NAME'),
            'email' => env('ADMIN_EMAIL'),
            'password' => Hash::make(env('ADMIN_PASSWORD')),
            'date_of_birth' =>Carbon::parse(env('ADMIN_DOB'))->timestamp,
            'phone_number' => env('ADMIN_PHONE'),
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
