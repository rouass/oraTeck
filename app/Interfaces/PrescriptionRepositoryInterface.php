<?php

namespace App\Interfaces;

use App\Models\Prescription;
use App\Models\MedicationPrescription;

interface PrescriptionRepositoryInterface
{
    public function create(string $patientId, string $doctorId, string $instructions, ?string $startDate, ?string $endDate, array $medications): Prescription;
    
    public function getById(string $id): ?Prescription;
    
    public function update(string $id, string $patientId, string $doctorId, string $instructions, ?string $startDate, ?string $endDate, array $medications): ?Prescription;
    
    public function delete(string $id): bool;
    
    public function addMedicationToPrescription(string $prescriptionId, string $medicationId, string $dosage, string $frequency, string $duration): MedicationPrescription;
    
    public function removeMedicationFromPrescription(string $prescriptionId, string $medicationId): bool;
}