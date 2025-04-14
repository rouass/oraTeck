<?php

namespace App\Services;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class DoctorDepartmentService
{
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}

    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive = true): array
    {
        DB::beginTransaction();

        try {
            $result = $this->repository->assignDepartment($doctorId, $departmentId, $isActive);
            DB::commit();
            
            return $result ;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool
    {
        return $this->repository->removeDoctorFromDepartment($doctorId, $departmentId);
    }

    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool
    {
        return $this->repository->restoreDoctorToDepartment($doctorId, $departmentId);
    }
}