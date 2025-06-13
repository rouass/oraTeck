<?php

namespace App\Interfaces;

use App\Models\Assistant;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface AssistantRepositoryInterface
{
    public function createAssistant(
        string $firstName,
        string $lastName,
        string $email,
        string $dateOfBirth,
        string $phoneNumber,
        int $departmentId,
        UploadedFile $cinDocument,
        UploadedFile $contractDocument,
        int $contractType
    ): Assistant;

    public function createInvitation(string $email, string $token, int $expirationHours): void;

    public function getPaginated(int $perPage = 15,?string $search = null,?int $departmentId = null,?string $sortField = 'created_at',?string $sortDirection = 'desc'): LengthAwarePaginator;

    public function getAll(): Collection;
    public function findById(int $id): ?Assistant;
    public function findByUserId(int $userId): ?Assistant;
    public function create(array $data): Assistant;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function getCount(): int;
    public function getByDepartment(int $departmentId): Collection;

  
}