<?php
return [
    'invitation' => [
        'greeting' => 'Hello :name,',
        'body' => 'You have been invited to join our system as an assistant.',
        'action' => 'Accept Invitation',
        'thanks' => 'Thanks,',
        'doctor_subject' => 'Join Our Team as a Doctor',
        'assistant_subject' =>'Medical Assistant Invitation',
        'patient_subject' => 'YourHealth Portal Access',
        'default_subject' => 'Your Invitation',
        'subjectResend' => 'new invitation send',
    ],
    'invitation_reminder' => [
        'subject' => 'Invitation Reminder',
        'greeting' => 'Hello,',
        'body' => 'You were invited to join our platform. Your invitation has been renewed.',
        'button_text' => 'Accept Invitation',
        'button_url' => 'invitation.accept',
        'button_params' => ['token' => '$token', 'email' => '$email'],
        'expiration_notice' => 'This invitation will expire in '.config('constants.expiration_invitation').' hours.',
        'signature' => 'Thanks,',
        'signature_name' => config('app.name'),
    ],    
];