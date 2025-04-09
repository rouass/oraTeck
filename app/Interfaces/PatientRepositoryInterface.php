<?php

namespace App\Interfaces;

use App\Models\Patient;
use Illuminate\Pagination\LengthAwarePaginator;

interface PatientRepositoryInterface
{
    public function getById(string $id): Patient;
    public function listPatients(?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator;
}