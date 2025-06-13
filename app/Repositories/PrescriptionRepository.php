<?php

namespace App\Repositories;

use App\Interfaces\PrescriptionRepositoryInterface;
use App\Models\Prescription;
use App\Models\MedicationPrescription;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MedicationRepositoryInterface;
use App\Services\PrescriptionNotificationService;

class PrescriptionRepository implements PrescriptionRepositoryInterface
{
    private MedicationRepositoryInterface $medicationRepository;
    private PrescriptionNotificationService $notificationService;
    
    public function __construct(
        MedicationRepositoryInterface $medicationRepository,
        PrescriptionNotificationService $notificationService
    ) {
        $this->medicationRepository = $medicationRepository;
        $this->notificationService = $notificationService;
    }
    
    public function getById(string $id): ?Prescription
    {
        return Prescription::find($id);
    }
    
    
public function create(string $patientId, string $doctorId, string $instructions, ?string $startDate, array $medications): Prescription 
{
    DB::beginTransaction();
    try {
        $prescription = new Prescription();
        $prescription->setPatientId($patientId)
            ->setDoctorId($doctorId)
            ->setInstructions($instructions)
            ->setStartDate($startDate ? (int)$startDate : time());
        $prescription->save();
        
        foreach ($medications as $medicationData) {
            $medicationId = $medicationData['medication_id'] ?? null;
            
            if (isset($medicationData['is_new_medication']) && $medicationData['is_new_medication'] && 
                isset($medicationData['medication_details'])) {
                $medication = $this->medicationRepository->createMedication($medicationData['medication_details']);
                $medicationId = $medication->getId();
            }
            
            $medicationPrescription = new MedicationPrescription();
            $medicationPrescription->setPrescriptionId($prescription->getId())
                ->setMedicationId($medicationId)
                ->setDosage($medicationData['dosage'])
                ->setFrequency($medicationData['frequency'])
                ->setDuration($medicationData['duration']);
            $medicationPrescription->save();
        }
        
        $this->notificationService->createDoseReminders($prescription);
        
        DB::commit();
        
        $freshPrescription = $prescription->fresh(['medications']);
        
        if ($freshPrescription->medications) {
            $freshPrescription->medications->transform(function ($medication) {
                $medicationArray = $medication->toArray();
                if (isset($medication->pivot)) {
                    $medicationArray['dosage'] = $medication->pivot->dosage;
                    $medicationArray['frequency'] = $medication->pivot->frequency;
                    $medicationArray['duration'] = $medication->pivot->duration;
                    $medicationArray['route'] = $medicationArray['route'] ?: 'oral';
                }
                return (object) $medicationArray;
            });
        }
        
        return $freshPrescription;
    } catch (\Exception $e) {
        DB::rollBack();
        throw $e;
    }
}
    
    public function getUserMedicalRecordAndAllergies(string $id): ?Prescription
    {
        return Prescription::with(['medications', 'patient', 'patient.user'])->find($id);
    }
    
    public function update(string $id, string $patientId, string $doctorId, string $instructions, ?string $startDate, array $medications): ?Prescription 
    {
        DB::beginTransaction();
        try {
            $prescription = Prescription::find($id);
            
            if (!$prescription) {
                return null;
            }
            
            $this->notificationService->deactivateReminders($id);
            
            $prescription->setPatientId($patientId)
                ->setDoctorId($doctorId)
                ->setInstructions($instructions)
                ->setStartDate($startDate);
            $prescription->save();
            
            MedicationPrescription::where('prescription_id', $id)->delete();
            
            foreach ($medications as $medicationData) {
                $medicationPrescription = new MedicationPrescription();
                $medicationPrescription->setPrescriptionId($prescription->getId())
                    ->setMedicationId($medicationData['medication_id'])
                    ->setDosage($medicationData['dosage'])
                    ->setFrequency($medicationData['frequency'])
                    ->setDuration($medicationData['duration']);
                $medicationPrescription->save();
            }
            
            $this->notificationService->createDoseReminders($prescription);
            
            DB::commit();
            return $prescription->fresh(['medications']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function delete(string $id): bool
    {
        DB::beginTransaction();
        try {
            $this->notificationService->deactivateReminders($id);
            
            MedicationPrescription::where('prescription_id', $id)->delete();
            $deleted = Prescription::destroy($id);
            
            DB::commit();
            return $deleted > 0;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function addMedicationToPrescription(string $prescriptionId, string $medicationId, string $dosage, string $frequency, string $duration): MedicationPrescription
    {
        DB::beginTransaction();
        try {
            $medicationPrescription = new MedicationPrescription();
            $medicationPrescription->setPrescriptionId($prescriptionId)
                ->setMedicationId($medicationId)
                ->setDosage($dosage)
                ->setFrequency($frequency)
                ->setDuration($duration);
            $medicationPrescription->save();
            
            $prescription = Prescription::find($prescriptionId);
            if ($prescription) {
                $this->notificationService->createDoseReminders($prescription);
            }
            
            DB::commit();
            return $medicationPrescription;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function removeMedicationFromPrescription(string $prescriptionId, string $medicationId): bool
    {
        DB::beginTransaction();
        try {
            $this->notificationService->deactivateReminders($prescriptionId, $medicationId);
            
            $deleted = MedicationPrescription::where('prescription_id', $prescriptionId)
                ->where('medication_id', $medicationId)
                ->delete() > 0;
            
            DB::commit();
            return $deleted;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}