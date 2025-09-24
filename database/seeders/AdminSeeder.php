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
        $requiredConfigs = [
            'admin_first_name',
            'admin_last_name',
            'admin_email', 
            'admin_password',
            'admin_date_of_birth',
            'admin_phone'
        ];

        $missingConfigs = [];

        foreach ($requiredConfigs as $config) {
            $value = config("constants.$config");
            if (empty($value)) {
                $missingConfigs[] = $config;
            }
        }

        if (!empty($missingConfigs)) {
            $this->command->error(trans('messages.missing_config'));
            return;
        }

        $email = config('constants.admin_email');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->command->error(trans('messages.invalid_email') . " ($email)");
            return;
        }

        $timestamp = Carbon::now()->timestamp;

        try {
            DB::Transaction();
            $user = User::create([
                'first_name' => config('constants.admin_first_name'),
                'last_name' => config('constants.admin_last_name'),
                'email' => $email,
                'password' => Hash::make(config('constants.admin_password')),
                'date_of_birth' => Carbon::parse(config('constants.admin_date_of_birth'))->timestamp,
                'phone_number' => config('constants.admin_phone'),
                'role' => config('constants.roles.admin'),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
                'deleted_at' => NULL,
            ]);

            Admin::create([
                'user_id' => $user->id,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
                'deleted_at' => NULL,
            ]);
            DB::Commit();

            $this->command->info(trans('messages.admin_created'));
        } catch (\Exception $e) {
            DB::Rollback();
            $this->command->error(trans('messages.admin_creation_failed') .  $e->getMessage());
        }
    }
}