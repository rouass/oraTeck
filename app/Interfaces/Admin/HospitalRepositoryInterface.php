<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;

interface HospitalRepositoryInterface 
{
    public function findById($id);
    public function create(string $name, string $address, string $email);
    public function update(int $id, string $name, string $address, string $email);
    public function delete($id);
    public function getAllPaginated(array $filters,int $perPage,int $page ,string $sortField,string $sortDirection): LengthAwarePaginator;
}