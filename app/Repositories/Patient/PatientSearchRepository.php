<?php

namespace App\Repositories\Patient;

use App\Interfaces\Patient\PatientSearchRepositoryInterface;
use App\Models\Patient;
use App\Models\User;
use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class PatientSearchRepository implements PatientSearchRepositoryInterface {
    public function __construct(
        private readonly Patient $patient, 
        private readonly User $user,
        private readonly Hospital $hospital
    ) {}
    
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator
    {
        $query = $this->patient->with('user');
        
        $query->whereHas('departments', function($q) use ($departmentId) {
            $q->where('departments.id', $departmentId);
        });
        
        if ($search) {
            $query->search($search);
        }
        
        if ($sortField === 'name') {
            $query->join('users', 'patients.user_id', '=', 'users.id')
                  ->orderBy('users.first_name', $sortDirection)
                  ->orderBy('users.last_name', $sortDirection)
                  ->select('patients.*');
        } else {
            $query->orderBy($sortField, $sortDirection);
        }
        
        return $query->paginate($perPage, ['*'], 'page', $page);
    }
    
    public function findByIdentifier(string $identifier)
    {
        $patient = $this->patient->byAccessKey($identifier)->first();
        
        if (!$patient) {
            $patient = $this->patient->where('cin', $identifier)->first();
        }
        
        if (!$patient) {
            $patient = $this->patient->whereHas('user', function($q) use ($identifier) {
                $q->where('phone_number', $identifier);
            })->first();
        }
        
        if (!$patient && strpos($identifier, ' ') !== false) {
            list($firstName, $lastName) = explode(' ', $identifier, 2);
            
            $patient = $this->patient->whereHas('user', function($q) use ($firstName, $lastName) {
                $q->where('first_name', 'like', $firstName . '%')
                  ->where('last_name', 'like', $lastName . '%');
            })->first();
        }
        
        return $patient;
    }
    
    public function isPatientInDepartment($patientId, int $departmentId): bool
    {
        return $this->patient->where('id', $patientId)
            ->whereHas('departments', function($q) use ($departmentId) {
                $q->where('departments.id', $departmentId);
            })
            ->exists();
    }
    
    public function getLimitedPatientInfo($patientId): array
    {
        $patient = $this->patient->select(['id', 'user_id', 'cin'])
            ->with(['user:id,first_name,last_name,phone_number,date_of_birth'])
            ->find($patientId);
        
        if (!$patient) {
            return [];
        }
        
        $departmentId = getAuthenticatedUser('api')->assistant->department_id;
        
        $blockId = \DB::table('departments')
            ->where('id', $departmentId)
            ->value('block_id');
            
        $hospitalId = null;
        if ($blockId) {
            $hospitalId = \DB::table('blocks')
                ->where('id', $blockId)
                ->value('hospital_id');
        }
        
        $isInCurrentHospital = false;
        if ($hospitalId) {
            $isInCurrentHospital = $this->patient->find($patientId)
                ->hospitals()
                ->where('hospitals.id', $hospitalId)
                ->exists();
        }
            
        $isInAnyHospital = $this->patient->find($patientId)
            ->hospitals()
            ->exists();
        
        $age = null;
        if ($patient->user->date_of_birth) {
            $dobDateTime = date_create($patient->user->date_of_birth);
            if ($dobDateTime !== false) {
                $age = date_diff($dobDateTime, date_create('now'))->y;
            }
        }
        
        return [
            'id' => $patient->id,
            'name' => $patient->user->first_name . ' ' . $patient->user->last_name,
            'phone_number' => $patient->user->phone_number,
            'cin' => $patient->cin, 
            'age' => $age,
            'registered_in_hospital' => $isInCurrentHospital,
            'registered_in_department' => false,
            'registered_in_system' => $isInAnyHospital,
            'location_status' => $isInCurrentHospital ? 'same_hospital' : ($isInAnyHospital ? 'other_hospital' : 'external')
        ];
    }
}