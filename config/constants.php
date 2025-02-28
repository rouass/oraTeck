<?php

return [
    'admin_first_name' => env('ADMIN_FIRST_NAME'),
    'admin_last_name' => env('ADMIN_LAST_NAME'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_date_of_birth' => env('ADMIN_DATE_OF_BIRTH'),
    'admin_phone' => env('ADMIN_PHONE'),
    'roles' => [
        'admin' => 'admin',
        'doctor' => 'doctor',
        'patient' => 'patient',
        'assistant' => 'assistant',
    ],
];
