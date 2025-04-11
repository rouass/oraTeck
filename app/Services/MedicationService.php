<?php

namespace App\Services;

use App\Interfaces\MedicationRepositoryInterface;

class MedicationService 
{
    public function __construct(
        private readonly MedicationRepositoryInterface $medicationRepository
    ) {}
    
    public function getMedicationDosageOptions(int $id): array
    {
        return $this->medicationRepository->getDosageOptions($id);
    }
}