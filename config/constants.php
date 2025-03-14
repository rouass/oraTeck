<?php

return [
    'admin_first_name' => env('ADMIN_FIRST_NAME'),
    'admin_last_name' => env('ADMIN_LAST_NAME'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_date_of_birth' => env('ADMIN_DATE_OF_BIRTH'),
    'admin_phone' => env('ADMIN_PHONE'),

    'app_url' => env('APP_URL'),
    'passport_url'=> env('PASSPORT_URL'),
    'passport_password_client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
    'passport_password_secret' => env('PASSPORT_PASSWORD_SECRET'),

    'roles' => [
        'admin' => 'admin',
        'doctor' => 'doctor',
        'patient' => 'patient',
        'assistant' => 'assistant',
    ],

    'hospital_name_length' => 255,
    'hospital_address_length' => 500,
    'hospital_email_length' => 255,
    'hospital_per_page_max' => 100,
    'hospital_per_page_min' => 1,
    'hospital_per_page_default' => 10,
    'hospital_per_page_min'=>1,
    'hospital_page_default'=>1,
    'hospital_page_min'=>1,
    'hospital_sort_default'=>'asc',
    'hospital_sort_fields' => ['name', 'address', 'email', 'created_at', 'updated_at'],
    'hospital_sort_directions' => ['asc', 'desc'],
    'assistant_name_length'=>255,
    'assistant_number'=>8,
];
