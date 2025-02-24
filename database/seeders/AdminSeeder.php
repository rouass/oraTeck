<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $timestamp = Carbon::now()->timestamp;

        try {
            $user = User::create([
                'first_name' => config('constants.admin_first_name'),
                'last_name' => config('constants.admin_last_name'),
                'email' => config('constants.admin_email'),
                'password' => Hash::make(config('constants.admin_password')),
                'date_of_birth' => Carbon::parse(config('constants.admin_dob'))->timestamp,
                'phone_number' => config('constants.admin_phone'),
                'role' => 'admin',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
            
            Admin::create([
                'user_id' => $user->id,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            Log::info('Admin user created successfully.');

        } catch (\Exception $e) {
            $this->command->error('Failed to create admin user. Please ensure all variables are filled.');
        }
    }
}
