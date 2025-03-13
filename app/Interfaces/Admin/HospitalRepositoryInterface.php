<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;

interface HospitalRepositoryInterface 
{
    public function getAll();
    public function findById($id);
    public function create(string $name, string $address, string $email);
    public function update(int $id, string $name, string $address, string $email);
    public function delete($id);
}