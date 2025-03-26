<?php

namespace App\Repositories;

use App\Interfaces\DoctorRepositoryInterface;
use App\Models\Doctor;
use App\Traits\UserInvitationTrait;

class DoctorRepository implements DoctorRepositoryInterface
{
    use UserInvitationTrait;

    public function createDoctor(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,string $speciality): Doctor 
    {
        $user = $this->createUser($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,config('constants.roles.doctor'));

        $doctor = new Doctor(['speciality' => $speciality]);
        $doctor->user()->associate($user);
        $doctor->save();

        $doctor->load('user');

        return $doctor;
    }

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $this->createUserInvitation($email,$token,$expirationHours,config('constants.roles.doctor'));
    }
}