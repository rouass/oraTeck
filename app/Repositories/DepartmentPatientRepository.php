<?php

namespace App\Repositories;

use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Models\DepartmentPatient;
use App\Models\Department;
use App\Models\Patient;
use Carbon\Carbon;

class DepartmentPatientRepository implements DepartmentPatientRepositoryInterface
{
    public function __construct(private readonly DepartmentPatient $departmentPatient,private readonly Department $department,private readonly Patient $patient)
    {}

    public function registerPatientToDepartment(int $patientId, int $departmentId): bool
    {
        $now = Carbon::now()->timestamp;
        
        $patient = $this->patient->findOrFail($patientId);
        $department = $this->department->findOrFail($departmentId);
        
        if (!$this->isPatientRegisteredInDepartment($patientId, $departmentId)) {
            $patient->departments()->attach($departmentId, ['created_at' => $now,'updated_at' => $now]);
            return true;
        }
        
        return false;
    }
    
    public function isPatientRegisteredInDepartment(int $patientId, int $departmentId): bool
    {
        return $this->departmentPatient
            ->where('patient_id', $patientId)
            ->where('department_id', $departmentId)
            ->exists();
    }
    
    public function getDepartmentsByPatientId(int $patientId)
    {
        $patient = $this->patient->findOrFail($patientId);
        return $patient->departments()->get();
    }
    
    public function getDepartmentById(int $id)
    {
        return $this->department->findOrFail($id);
    }
    
    public function getDepartmentPatients(int $departmentId, ?string $search , ?int $perPage , ?int $page, ?string $sortField, ?string $sortDirection )
    {
        $query = $this->patient->with('user')
            ->whereHas('departments', function($query) use ($departmentId) {
                $query->where('department_id', $departmentId);
            });
        
        if ($search) {
            $query->whereHas('user', function($q) use ($search) {
                $q->search($search);
            });
        }
        
        if ($sortField && $sortDirection) {
            if (in_array($sortField, ['id', 'created_at', 'updated_at'])) {
                $query->orderBy($sortField, $sortDirection);
            } else {
                $query->whereHas('user', function($q) use ($sortField, $sortDirection) {
                    $q->orderBy($sortField, $sortDirection);
                });
            }
        }
        
        return $query->paginate($perPage, ['*'], 'page', $page);
    }
}