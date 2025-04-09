<?php

namespace App\Interfaces;

interface AllergyCheckServiceInterface
{
    public function checkMedicationAllergies(int $patientId, array $medicationIds): array;
}