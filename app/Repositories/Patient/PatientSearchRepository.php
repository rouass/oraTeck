<?php

namespace App\Repositories\patient;

use App\Interfaces\Patient\PatientSearchRepositoryInterface;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class PatientSearchRepository implements PatientSearchRepositoryInterface
{
    public function __construct(private readonly Patient $patient, private readonly User $user)
    {}
    
    public function searchPatients(?string $search, int $departmentId, int $perPage, int $page, string $sortField, string $sortDirection)
    {
        $query = $this->patient->with('user');

        $query->whereHas('departments', function($q) use ($departmentId) {
            $q->where('departments.id', $departmentId);
        });
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($subQ) use ($search) {
                    $subQ->where('first_name', 'LIKE', "%{$search}%")
                        ->orWhere('last_name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                })
                ->orWhere('access_key', 'LIKE', "%{$search}%");
            });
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
        return $this->patient->where('access_key', $identifier)
            ->orWhereHas('user', function($q) use ($identifier) {
                $q->where('cin', $identifier);
            })
            ->first();
    }
    
    public function isPatientInDepartment(string $patientId, int $departmentId): bool
    {
        return $this->patient->where('id', $patientId)
            ->whereHas('departments', function($q) use ($departmentId) {
                $q->where('departments.id', $departmentId);
            })
            ->exists();
    }
    
    public function getLimitedPatientInfo(string $patientId): array
    {
        $patient = $this->patient->select(['id', 'user_id'])
            ->with(['user:id,first_name,last_name'])
            ->find($patientId);
            
        if (!$patient) {
            return [];
        }
        
        return [
            'id' => $patient->id,
            'name' => $patient->user->first_name . ' ' . $patient->user->last_name,
            'message' => trans('messages.patient.not_in_department_limited_info')
        ];
    }
}