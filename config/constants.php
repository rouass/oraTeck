<?php

return [
    'admin_first_name' => env('ADMIN_FIRST_NAME'),
    'admin_last_name' => env('ADMIN_LAST_NAME'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),
    'admin_date_of_birth' => env('ADMIN_DATE_OF_BIRTH'),
    'admin_phone' => env('ADMIN_PHONE'),

    'appurl' => env('APP_URL'),
    'passporturl'=> env('PASSPORT_URL'),
    'passportpassword_client_id' => env('PASSPORT_PASSWORD_CLIENT_ID'),
    'passportpassword_secret' => env('PASSPORT_PASSWORD_SECRET'),
    'passportrefresh_token_secret' => env('PASSPORT_REFRESH_TOKEN_SECRET'), 
    
    'roles' => [
        'admin' => 'admin',
        'doctor' => 'doctor',
        'patient' => 'patient',
        'assistant' => 'assistant',
    ],
];
