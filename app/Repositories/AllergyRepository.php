<?php

namespace App\Repositories;

use App\Interfaces\AllergyRepositoryInterface;
use App\Models\Allergy;
use App\Models\AllergyMedication;
use Illuminate\Database\Eloquent\Collection;
use App\Models\AllergyMedication;

class AllergyRepository implements AllergyRepositoryInterface
{
    public function createOrUpdate(array $data): Allergy
    {
        return Allergy::firstOrCreate(
            ['name' => $data['name']],
            $data
        );
    }
    
    public function associateWithMedication(int $allergyId, int $medicationId): void
    {
        AllergyMedication::firstOrCreate([
            'medication_id' => $medicationId,
            'allergy_id' => $allergyId
        ]);
    }

    public function getAllergiesByPatientId(int $patientId): Collection
    {
        return Allergy::whereHas('patients', function($query) use ($patientId) {
            $query->where('patient_id', $patientId);
        })->get();
    }
    
    public function getAllergiesByMedicationIds(array $medicationIds): Collection
    {
        return Allergy::whereHas('medications', function($query) use ($medicationIds) {
            $query->whereIn('medication_id', $medicationIds);
        })->get();
    }
}