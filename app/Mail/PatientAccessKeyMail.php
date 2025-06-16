<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Patient;

class PatientAccessKeyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Patient $patient,
        public string $accessKey
    ) {}

    public function build()
    {
        $content = [
            'subject' => 'Votre clé d\'accès au portail médical',
            'body' => 'Votre compte a été créé avec succès dans notre système de portail médical.',
            'access_key' => $this->accessKey,
            'signature' => 'Équipe du portail ORATeck',
        ];

        return $this->subject($content['subject'])
                    ->markdown('emails.patient-access-key')
                    ->with([
                        'content' => $content,
                        'patientName' => $this->patient->first_name . ' ' . $this->patient->last_name,
                    ]);
    }
}