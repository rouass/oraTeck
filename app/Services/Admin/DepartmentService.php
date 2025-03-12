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
        if (!$department) {
            throw new InvalidCredentialsException(trans('messages.admin.department_not_found'), Response::HTTP_NOT_FOUND);
        }
        return $department;
    }

    public function createDepartment(array $data): Model
    {
        return $this->departmentRepository->createDepartment($data['name'], $data['block_id']);
    }

    public function updateDepartment(int $id, array $data): Model
    {
        $department = $this->departmentRepository->updateDepartment($id, $data);
        if (!$department) {
            throw new InvalidCredentialsException(trans('messages.admin.department_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $department;
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->departmentRepository->deleteDepartment($id);
    }
}