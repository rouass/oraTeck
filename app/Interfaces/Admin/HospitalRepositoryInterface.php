<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;

interface HospitalRepositoryInterface 
{
    public function findById($id);
    public function create(string $name, string $address, string $email);
    public function update(int $id, string $name, string $address, string $email);
    public function delete($id);
    public function getAllPaginated(string $search,int $perPage,int $page ,string $sortField,string $sortDirection): LengthAwarePaginator;
    public function isPatientRegistered(int $id,int $patientId):bool;
}