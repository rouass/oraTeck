<?php namespace App\Interfaces;

use App\Models\Doctor;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

interface DoctorRepositoryInterface
{
    public function createDoctor(string $firstName, string $lastName, string $email, string $dateOfBirth, string $phoneNumber, string $speciality, UploadedFile $cinDocument, UploadedFile $contractDocument, int $contractType): Doctor;
    public function getAllPaginatedDoctors(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
    public function findById(string $id): ?Doctor;
}