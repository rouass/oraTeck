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
    'frontend_url' => env('FRONTEND_URL'),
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
    'department_name_length'=>255,
    'hospital_sort_fields' => ['name', 'address', 'email', 'created_at'],
    'sort_directions' => ['asc', 'desc'],
    'department_sort_fields' => ['created_at', 'name'],
    'hospital_sort_fields' => ['created_at','name', 'address', 'email'],
    'block_sort_fields' => ['created_at', 'name'],
    'block_name_length' => 150,
    'assistant_name_length'=>255,
    'assistant_number'=>8,
    'expiration_invitation'=>24,
    'invitation_sort_fields' => ['created_at', 'email', 'expires_at'],
    'invitation_status' => [
            'pending' => 'pending',
            'invalid' => 'invalid',
            'used'    => 'used',
            'expired' => 'expired',
            'valid'   => 'valid',
    ],
    'token_length' => 60,
    'password_length'=>8,
    'urls' => [
        'assistant_invite' => '/assistant/invite/{token}?email={email}',
    ],
    'department_sort_fields' => ['created_at','name'],
    'doctor_sort_fields' => ['created_at','speciality','user.first_name','user.last_name'],
    'per_page_min' => 1,
    'patient_sort_fields' => ['created_at', 'gender', 'blood_group', 'emergency_contact_name', 'emergency_contact_phone','full_name','email','date_of_birth','first_name','last_name'],
    'roles' => [
        'admin' => 1,
        'chief_doctor' => 2,
        'doctor' => 3,
        'assistant' => 4,
        'patient' => 5
    ],
    'document_types' => [
        'report' => 'report',
        'exam'   => 'exam',
    ],
    'age_min' => 20,
    'age_max' => 100,

    'working_days' => [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ],

    'appointments' => [
        'slot_duration' => 15, 
        'statuses' => [
            'scheduled' => 'scheduled',
            'confirmed' => 'confirmed',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            'no_show' => 'no_show',
        ]
    ],

    'openfda' => [
        'api_url' => 'https://api.fda.gov/drug/label.json',
        'search_params' => '_exists_:adverse_reactions+AND+_exists_:drug_interactions',
        'default_limit' => 100,
    ],
    'allergies' => [
        'common_allergies' => [
            'rash', 'hives', 'itching', 'swelling', 'skin reaction', 'pruritus', 'urticaria',
            'erythema', 'eczema', 'dermatitis', 'photosensitivity', 'exfoliative dermatitis',
            'stevens-johnson syndrome', 'toxic epidermal necrolysis',
            
            'difficulty breathing', 'wheezing', 'bronchospasm', 'dyspnea', 'respiratory distress',
            'throat tightness', 'laryngeal edema', 'pharyngeal edema', 'asthma',
            
            'anaphylaxis', 'anaphylactic shock', 'angioedema', 'hypersensitivity',
            'allergic reaction', 'serum sickness',
            
            'nausea', 'vomiting', 'diarrhea', 'abdominal pain', 'abdominal cramps',
            
            'dizziness', 'headache', 'confusion', 'syncope', 'vertigo',
            
            'tachycardia', 'hypotension', 'fever', 'chills', 'malaise',
            'joint pain', 'arthralgia', 'myalgia', 'lymphadenopathy',
            
            'penicillin allergy', 'sulfa allergy', 'nsaid allergy', 'aspirin allergy',
            'iodine allergy', 'contrast media allergy', 'latex allergy',
            'vaccine allergy', 'antibiotic allergy', 'opioid allergy'
        ],

        'allergy_patterns' => [
            '/[^.!?]*(?:allerg|hypersensitivity)[^.!?]*[.!?]/',
            '/[^.!?]*(?:contraindicated|contraindication)[^.!?]*[.!?]/',
            '/[^.!?]*(?:should not be used)[^.!?]*[.!?]/',
            '/[^.!?]*(?:may cause severe)[^.!?]*[.!?]/',
            '/[^.!?]*(?:discontinue (?:if|when))[^.!?]*[.!?]/'
        ],
        
        'default_severity' => 'Unknown',
    ],




    'appointments' => [
        'statuses' => [
            'scheduled' => 'scheduled',
            'confirmed' => 'confirmed',
            'completed' => 'completed',
            'cancelled' => 'cancelled',
            'no_show' => 'no_show',
        ],
        'slot_duration' => 30, // in minutes
    ],
    
    'appointment_change_requests' => [
        'statuses' => [
            'pending' => 'pending',
            'approved' => 'approved',
            'denied' => 'denied',
        ],
    ],
    

];
