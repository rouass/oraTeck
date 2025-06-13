<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;

interface HospitalRepositoryInterface
{
    public function findById($id);
    
    public function create(
        string $name, 
        string $address, 
        string $city,
        string $state,
        string $postalCode,
        string $country,
        string $email,
        ?string $phoneNumber = null,
        ?string $website = null,
        int $bedCapacity = 0
    );
    
    public function update(
        int $id,
        string $name, 
        string $address, 
        string $city,
        string $state,
        string $postalCode,
        string $country,
        string $email,
        ?string $phoneNumber = null,
        ?string $website = null,
        int $bedCapacity = 0
    );
    
    public function delete($id);
    
    public function getAllPaginated(
        string $search,
        int $perPage,
        int $page,
        string $sortField,
        string $sortDirection
    ): LengthAwarePaginator;
    
    public function isPatientRegistered(int $id, int $patientId): bool;
}