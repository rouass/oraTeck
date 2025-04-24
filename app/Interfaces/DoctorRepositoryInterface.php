<?php

namespace App\Interfaces;

use App\Models\Doctor;
use Illuminate\Pagination\LengthAwarePaginator;

interface DoctorRepositoryInterface
{
    public function createDoctor(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,string $speciality,): Doctor;
    public function createInvitation(string $email, string $token, int $expirationHours): void;
    public function getAllPaginatedDoctors(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
    public function findById(string $id): ?Doctor;
}