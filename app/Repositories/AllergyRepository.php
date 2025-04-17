<?php

namespace App\Repositories;

use App\Interfaces\AllergyRepositoryInterface;
use App\Models\Allergy;
use App\Models\AllergyMedication;
use Illuminate\Database\Eloquent\Collection;

class AllergyRepository implements AllergyRepositoryInterface
{
    public function createOrUpdate(array $data): Allergy
    {
        $allergy = Allergy::where('name', $data['name'])->first();

        if (!$allergy) {
            $allergy = new Allergy();
        }

        if (isset($data['name'])) {
            $allergy->setName($data['name']);
        }

        if (isset($data['severity'])) {
            $allergy->setSeverity($data['severity']);
        }

        $allergy->save();

        return $allergy;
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
