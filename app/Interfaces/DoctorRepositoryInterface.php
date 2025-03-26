<?php

namespace App\Interfaces;

use App\Models\Doctor;

interface DoctorRepositoryInterface
{
    public function createDoctor(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,string $speciality,): Doctor;
    public function createInvitation(string $email, string $token, int $expirationHours): void;
}