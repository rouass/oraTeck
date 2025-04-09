<?php

namespace App\Services;

use App\Interfaces\PatientRepositoryInterface;

class PatientService
{
    public function __construct(
        private readonly PatientRepositoryInterface $repository
    ) {}

    public function getPatient(string $id)
    {
        return $this->repository->getById($id);
    }

    public function listPatients(?string $search,int $perPage,int $page,?string $sortField,?string $sortDirection)
    {
        return $this->repository->listPatients($search,$perPage,$page,$sortField,$sortDirection);
    }
}