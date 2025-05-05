<?php

namespace App\Services;

use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
class DoctorDepartmentService {
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}
    
    public function assignDepartment(
        string $doctorId, 
        string $departmentId, 
        bool $isActive = true,
        array $workingDays = []
    ): array
    {
        DB::beginTransaction();
        
        try {
            
            $result = $this->repository->assignDepartment($doctorId, $departmentId, $isActive, $workingDays);
            DB::commit();
            
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }
    
    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool
    {
        DB::beginTransaction();
        
        try {
            $result = $this->repository->removeDoctorFromDepartment($doctorId, $departmentId);
            DB::commit();
            
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool
    {
        DB::beginTransaction();
        
        try {
            $result = $this->repository->restoreDoctorToDepartment($doctorId, $departmentId);
            DB::commit();
            
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}