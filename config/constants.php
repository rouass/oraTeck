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

    'per_page_min' => 1,
    'per_page_default' => 10,
    'page_default'=>1,
    'page_min'=>1,
    'hospital_name_length' => 255,
    'hospital_address_length' => 500,
    'hospital_email_length' => 255,
    'block_name_length' => 150,
    'hospital_sort_fields' => ['created_at','name', 'address', 'email'],
    'sort_directions' => ['asc', 'desc'],
    'block_sort_fields' => ['created_at', 'name'],
    'block_name_length' => 150,
    'assistant_name_length'=>255,
    'assistant_number'=>8,
    'expiration_invitation'=>24,
    'invitation_sort_fields' => ['created_at', 'email', 'expires_at'],
    'roles' => [
        'admin' => 'admin',
        'doctor' => 'doctor',
        'patient' => 'patient',
        'assistant' => 'assistant',
    ],

    'invitation_status' => [
        'pending' => 'pending',
        'accepted' => 'accepted',
        'expired' => 'expired',
    ],

    'token_length' => 60,
    'urls' => [
        'assistant_invite' => '/assistant/invite/{token}?email={email}',
    ],
];
