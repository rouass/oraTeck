<?php

namespace App\Repositories;

use App\Models\MedicationDosage;

class MedicationDosageRepository
{
    public function create(array $data): MedicationDosage
    {
        return MedicationDosage::create($data);
    }
    
    public function update(int $id, array $data): MedicationDosage
    {
        $dosage = MedicationDosage::findOrFail($id);
        $dosage->update($data);
        return $dosage;
    }
    
    public function findByMedicationId(int $medicationId): array
    {
        return MedicationDosage::where('medication_id', $medicationId)->get()->toArray();
    }
    
    public function delete(int $id): bool
    {
        return MedicationDosage::destroy($id) > 0;
    }
    
    public function deleteByMedicationId(int $medicationId): int
    {
        return MedicationDosage::where('medication_id', $medicationId)->delete();
    }
}