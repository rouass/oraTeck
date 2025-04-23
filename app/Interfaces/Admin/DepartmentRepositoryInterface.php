<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface DepartmentRepositoryInterface
{
    public function createDepartment(string $name, int $block_id);
    public function updateDepartment($id, string $name, int $block_id):Model;
    public function deleteDepartment($id): bool;
    public function getAllDepartments(string $search,int $per_page,int $page ,string $sort_field,string $sort_direction): LengthAwarePaginator ;
    public function getDepartmentById($id): Model;
    public function getDepartmentDetails(int $id): Model;
}
