<?php

namespace App\Services;

use App\Interfaces\Admin\PrescriptionRepositoryInterface;
use App\Interfaces\Admin\PrescriptionServiceInterface;
use App\Interfaces\Admin\MedicationRepositoryInterface;
use App\Interfaces\Admin\AllergyCheckServiceInterface;
use App\Models\Patient;
use App\Models\Medication;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PrescriptionService implements PrescriptionServiceInterface
{
    public function __construct(
        private readonly PrescriptionRepositoryInterface $prescriptionRepository,
        private readonly AllergyCheckServiceInterface $allergyCheckService,
        private readonly MedicationRepositoryInterface $medicationRepository
    ) {}

    public function checkPrescriptionAllergies(string $patientId, array $medicationIds): array
    {
        return $this->allergyCheckService->checkMedicationAllergies((int) $patientId, $medicationIds);
    }

    public function forcePrescriptionCreation(
        string $patientId,
        string $doctorId,
        string $instructions,
        ?string $startDate,
        array $medications
    ): Prescription {
        return $this->prescriptionRepository->create($patientId, $doctorId, $instructions, $startDate, $medications);
    }

    public function createPrescription(
        string $patientId, 
        string $doctorId, 
        string $instructions, 
        ?string $startDate, 
        array $medications
    ): Prescription {
        $medicationIds = [];
        foreach ($medications as $medication) {
            if (!(isset($medication['is_new_medication']) && $medication['is_new_medication'])) {
                if (isset($medication['medication_id'])) {
                    $medicationIds[] = $medication['medication_id'];
                }
            }
        }

        if (!empty($medicationIds)) {
            $allergyCheck = $this->allergyCheckService->checkMedicationAllergies((int) $patientId, $medicationIds);
            
            if ($allergyCheck['has_conflicts']) {
                $conflictMedications = array_map(function($conflict) {
                    return $conflict['medication_name'];
                }, $allergyCheck['conflicts']);
                
                throw new \Exception(
                    trans('messages.alert_allergy_medications') . ' ' . implode(', ', array_unique($conflictMedications))
                );
            }
        }

        return $this->prescriptionRepository->create($patientId, $doctorId, $instructions, $startDate, $medications);
    }

    public function updatePrescription(string $prescriptionId,string $patientId,string $doctorId,string $instructions,?string $startDate,array $medications): ?Prescription
    {
        $medicationIds = [];
        foreach ($medications as $medication) {
            if (!(isset($medication['is_new_medication']) && $medication['is_new_medication'])) {
                if (isset($medication['medication_id'])) {
                    $medicationIds[] = $medication['medication_id'];
                }
            }
        }

        if (!empty($medicationIds)) {
            $allergyCheck = $this->allergyCheckService->checkMedicationAllergies((int) $patientId, $medicationIds);
            
            if ($allergyCheck['has_conflicts']) {
                $conflictMedications = array_map(function($conflict) {
                    return $conflict['medication_name'];
                }, $allergyCheck['conflicts']);
                
                throw new \Exception(
                    trans('messages.alert_allergy_medications') . ' ' . implode(', ', array_unique($conflictMedications))
                );
            }
        }

        return $this->prescriptionRepository->update($prescriptionId, $patientId, $doctorId, $instructions, $startDate, $medications);
    }

    public function addMedicationToPrescription(string $prescriptionId, string $medicationId, string $dosage, string $frequency, string $duration, ?array $medicationDetails = null): bool 
    {
        $prescription = Prescription::find($prescriptionId);
        if (!$prescription) {
            throw new ModelNotFoundException(trans('messages.prescription_not_found'));
        }

        if ($medicationDetails !== null) {
            $medication = $this->medicationRepository->createMedication($medicationDetails);
            $medicationId = $medication->getId();
        } else {
            $allergyCheck = $this->allergyCheckService->checkMedicationAllergies(
                (int) $prescription->getPatientId(),
                [(int) $medicationId]
            );
            
            if ($allergyCheck['has_conflicts']) {
                $conflictNames = array_unique(array_column($allergyCheck['conflicts'], 'medication_name'));
                throw new \Exception(
                    trans('messages.medications_allergies') . ' ' . implode(', ', $conflictNames)
                );
            }
        }

        $this->prescriptionRepository->addMedicationToPrescription($prescriptionId,$medicationId,$dosage,$frequency,$duration);

        return true;
    }

    public function removeMedicationFromPrescription(string $prescriptionId, string $medicationId): bool
    {
        return $this->prescriptionRepository->removeMedicationFromPrescription($prescriptionId, $medicationId);
    }

    public function getPrescriptionById(string $prescriptionId): ?Prescription
    {
        return $this->prescriptionRepository->getById($prescriptionId);
    }

    public function getPrescriptionWithMedicalRecord(string $prescriptionId): ?Prescription
    {
        return $this->prescriptionRepository->getUserMedicalRecordAndAllergies($prescriptionId);
    }

    public function deletePrescription(string $prescriptionId): bool
    {
        return $this->prescriptionRepository->delete($prescriptionId);
    }
}