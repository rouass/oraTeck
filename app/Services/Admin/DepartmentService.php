<?php

namespace App\Services\Admin;

use App\Repositories\Admin\DepartmentRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;

class DepartmentService
{
    protected $departmentRepository;

    public function __construct(DepartmentRepository $departmentRepository)
    {
        $this->departmentRepository = $departmentRepository;
    }

    public function getAllDepartments(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->departmentRepository->getAllDepartments($filters, $perPage);
    }

    public function getDepartmentById(int $id): Model
    {
        $department = $this->departmentRepository->getDepartmentById($id);
        return $department;
    }

    public function createDepartment(array $data): Model
    {
        return $this->departmentRepository->createDepartment($data['name'], $data['block_id']);
    }

    public function updateDepartment(int $id, string $name, int $blockId): Model
    {
        $department = $this->departmentRepository->updateDepartment($id, $name, $blockId);
        return $department;
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->departmentRepository->deleteDepartment($id);
    }
}