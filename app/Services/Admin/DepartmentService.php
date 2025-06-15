<?php

namespace App\Services\Admin;

use App\Repositories\Admin\DepartmentRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DepartmentService
{
    protected $departmentRepository;

    public function __construct(DepartmentRepository $departmentRepository)
    {
        $this->departmentRepository = $departmentRepository;
    }

    public function getAllDepartments(?string $search, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator
    {
        return $this->departmentRepository->getAllDepartments($search, $perPage, $page, $sortField, $sortDirection);
    }

    public function getDepartmentById(int $id): Model
    {
        $department = $this->departmentRepository->getDepartmentById($id);
        if (!$department) {
            throw new ModelNotFoundException(trans('messages.admin.department_not_found'));
        }
        return $department;
    }

    public function createDepartment(string $name, int $blockId, int $numberOfBeds = 0, int $numberOfRooms = 0)
    {
        DB::beginTransaction();
        try {
            $department = $this->departmentRepository->createDepartment($name, $blockId, $numberOfBeds, $numberOfRooms);
            DB::commit();
            return $department;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function updateDepartment(int $id, string $name, int $blockId, int $numberOfBeds = 0, int $numberOfRooms = 0): Model
    {
        DB::beginTransaction();
        try {
            $department = $this->departmentRepository->updateDepartment($id, $name, $blockId, $numberOfBeds, $numberOfRooms);
            DB::commit();
            return $department;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->departmentRepository->deleteDepartment($id);
    }

    public function getDepartmentDetails(int $id): Model
    {
        try {
            $department = $this->departmentRepository->getDepartmentDetails($id);
            return $department;
        } catch (ModelNotFoundException $e) {
            throw new ModelNotFoundException(trans('messages.admin.department_not_found'));
        }
    }

    public function getDepartmentsByBlockId(int $blockId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator
    {
        return $this->departmentRepository->getDepartmentsByBlockId($blockId, $search, $perPage, $page, $sortField, $sortDirection);
    }
}