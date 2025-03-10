<?php

return [
    'auth' => [
        'login_success' => 'Login successful.',
<<<<<<< HEAD
        'password_reset_success' => 'Password reset successfully',
        'password_reset_failed' => 'Password reset failed',
        'reset_link_sent' => 'Password reset link sent successfully',
        'reset_link_valid' => 'Reset token is valid',
        'invalid_token' => 'Invalid reset token',
        'reset_link_failed' => 'Failed to send reset link',
=======
        'unauthorized' => 'Unauthorized.',
        'not_authenticated' => 'Unauthorized. User not authenticated.',
>>>>>>> develop
        'logout_success'=> 'logout success',
        'unauthenticated'=>'Unauthenticated',
        'logout_failed'=>'Logout failed',
        'invalid_refresh_token' =>'invalid refresh token',
        'token_refreshed' =>'Token refreshed',
        'failed_to_refresh_token'=>'failed to refresh token'
    ],
    'admin' => [
        'not_admin' => 'Unauthorized. User is not an admin.',
        'admin_creation_failed' => 'Failed to create admin user.',
        'admin_created' => 'Admin user created successfully!',
        'hospital_created' => 'Hospital added successfully.',
        'hospital_deleted' => 'Hospital deleted successfully.',
   ],
    'success' => 'Operation successful',
    'error_occurred' => 'An error occurred',
    'invalid_credentials' => 'Invalid credentials, please try again.',
    'validation_errors' => 'An error in validation , fill all data'
];