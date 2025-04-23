<?php

namespace App\Repositories;

use App\Interfaces\PatientRepositoryInterface;
use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientRepository implements PatientRepositoryInterface
{
    public function getById(string $id): Patient
    {
        return Patient::with(['user', 'medicalRecord', 'allergies'])
            ->findOrFail($id);
    }

    public function listPatients(?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator
    {
        return Patient::with('user')
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
    }
}