<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface DepartmentRepositoryInterface
{
    public function createDepartment(string $name, int $blockId): Model;
    public function updateDepartment($id, string $name, int $blockId): Model;
    public function deleteDepartment($id): bool;
    public function getAllDepartments(array $filters, int $perPage): LengthAwarePaginator;
    public function getDepartmentById($id): Model;
}
