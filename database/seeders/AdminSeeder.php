<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Config\config ;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $timestamp = Carbon::now()->timestamp;

        try {

            $user = User::create([
                'first_name' => config('constants.ADMIN_FIRST_NAME'),
                'last_name' => config('constants.ADMIN_LAST_NAME'),
                'email' => config('constants.ADMIN_EMAIL'),
                'password' => Hash::make(config('constants.ADMIN_PASSWORD')),
                'date_of_birth' => Carbon::parse(config('constants.ADMIN_DOB'))->timestamp,
                'phone_number' => config('constants.ADMIN_PHONE'),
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
            $this->command->error('Failed to create admin user. Please ensure to be all the variables filled.');
        }
    }
}
