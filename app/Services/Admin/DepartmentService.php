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

    public function getAllDepartments(string $search,int $per_page,int $page ,string $sort_field,string $sort_direction): LengthAwarePaginator 
    {
        return $this->departmentRepository->getAllDepartments($filters, $perPage, $sortField, $sortDirection);
    }

    public function getDepartmentById(int $id): Model
    {
        $department = $this->departmentRepository->findById($id);
        if (!$department) {
            throw new ModelNotFoundException(trans('messages.admin.department_not_found'));
        }
        return $department;
    }

    public function createDepartment(string $name, int $block_Id)
    {
        DB::beginTransaction();
        try {
            $department = $this->departmentRepository->createDepartment($name, $block_id);
            DB::commit();
            return $department;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function updateDepartment(int $id, string $name, int $block_id): Model
    {
        DB::beginTransaction();
        try {
            $department = $this->departmentRepository->updateDepartment($id, $name, $block_id);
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
}