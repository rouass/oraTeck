<?php

return [
    'openapi' => '3.0.0',
    'info' => [
        'title' => 'My API',
        'version' => '1.0.0',
        'description' => 'API documentation for My Application',
        'contact' => [
            'email' => 'support@example.com',
        ],
    ],
    'servers' => [
        [
            'url' => env('APP_URL', 'http://localhost:8000'),
            'description' => 'Local server',
        ],
    ],
    'components' => [
        'schemas' => [
            'LoginRequest' => [
                'type' => 'object',
                'properties' => [
                    'email' => [
                        'type' => 'string',
                        'example' => 'user@example.com'
                    ],
                    'password' => [
                        'type' => 'string',
                        'example' => 'password123'
                    ]
                ]
            ],
            'ApiResponse' => [
                'type' => 'object',
                'properties' => [
                    'success' => [
                        'type' => 'boolean',
                        'example' => true
                    ],
                    'message' => [
                        'type' => 'string',
                        'example' => 'Login successful'
                    ],
                    'data' => [
                        'type' => 'object',
                        'properties' => [
                            'user_id' => [
                                'type' => 'integer',
                                'example' => 1
                            ],
                            'role' => [
                                'type' => 'string',
                                'example' => 'admin'
                            ],
                            'token' => [
                                'type' => 'string',
                                'example' => 'eyJhbGciOiJIUzI1NiIsInR...'
                            ],
                            'refresh_token' => [
                                'type' => 'string',
                                'example' => 'e2b2c...'
                            ]
                        ]
                    ]
                ]
            ]
        ],
        'responses' => [
            'UnauthorizedError' => [
                'description' => 'Invalid credentials',
                'content' => [
                    'application/json' => [
                        'schema' => [
                            '$ref' => '#/components/schemas/ApiResponse'
                        ]
                    ]
                ]
            ],
            'InternalServerError' => [
                'description' => 'Internal server error',
                'content' => [
                    'application/json' => [
                        'schema' => [
                            '$ref' => '#/components/schemas/ApiResponse'
                        ]
                    ]
                ]
            ]
        ]
    ]
];
