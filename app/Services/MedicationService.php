<?php

namespace App\Services;

use App\Interfaces\MedicationRepositoryInterface;
use App\Models\Medication;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Collection;

class MedicationService
{
    public function __construct(private readonly MedicationRepositoryInterface $medicationRepository)
    {}

    public function searchMedications(string $query): Collection
    {
        return $this->medicationRepository->searchByName($query);
    }

    public function findByName(string $name): Medication
    {
        $medication = $this->medicationRepository->findByName($name);

        if (!$medication) {
            throw new ModelNotFoundException("Medication not found with name: $name");
        }

        return $medication;
    }

    public function formatMedicationsForSearch(Collection $medications): array
    {
        return $medications->map(function ($medication) {
            return [
                'id' => $medication->id,
                'name' => $medication->getName(),
                'brand_name' => $medication->getBrandName(),
                'generic_name' => $medication->getGenericName(),
                'dosage_form' => $medication->getDosageForm(),
                'dosage_strength' => $medication->getDosageStrength()
            ];
        })->toArray();
    }
}