<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'passport' => [
        'login_endpoint'  => env('PASSPORT_LOGIN_ENDPOINT', 'http://localhost:8000/oauth/token'),
        'token_endpoint'  => env('PASSPORT_TOKEN_ENDPOINT', 'http://localhost:8000/oauth/token'),
    ],
    'nlp' => [
    'endpoint' => env('NLP_SERVICE_ENDPOINT', 'http://nlp-service:5000'),
    'timeout' => env('NLP_SERVICE_TIMEOUT', 1200),
    'enabled' => env('NLP_SERVICE_ENABLED', true),
],
 'twilio' => [
    'sid' => env('TWILIO_ACCOUNT_SID'),
    'token' => env('TWILIO_AUTH_TOKEN'),
    'from' => env('TWILIO_FROM_NUMBER'),
    'enabled' => env('SMS_NOTIFICATIONS_ENABLED', false),
],

'pusher' => [
    'driver' => 'pusher',
    'key' => env('PUSHER_APP_KEY'),
    'secret' => env('PUSHER_APP_SECRET'),
    'app_id' => env('PUSHER_APP_ID'),
    'options' => [
        'cluster' => env('PUSHER_APP_CLUSTER'),
        'useTLS' => true,
    ],
],
'options' => [
  'cluster' => 'eu',
  'useTLS' => true
],

];
