<?php

namespace App\Repositories;

use App\Interfaces\PrescriptionRepositoryInterface;
use App\Models\Prescription;
use App\Models\MedicationPrescription;
use Illuminate\Support\Facades\DB;
use App\Interfaces\MedicationRepositoryInterface;

class PrescriptionRepository implements PrescriptionRepositoryInterface
{
    private MedicationRepositoryInterface $medicationRepository;
    
    public function getById(string $id): ?Prescription
    {
        return Prescription::find($id);
    }
    public function __construct(MedicationRepositoryInterface $medicationRepository)
    {
        $this->medicationRepository = $medicationRepository;
    }
    
    public function create(string $patientId, string $doctorId, string $instructions, ?string $startDate, ?string $endDate, array $medications): Prescription 
    {
        DB::beginTransaction();
        try {
            $prescription = new Prescription();
            $prescription->setPatientId($patientId)
                ->setDoctorId($doctorId)
                ->setInstructions($instructions)
                ->setStartDate($startDate)
                ->setEndDate($endDate);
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
            
            DB::commit();
            return $prescription->fresh(['medications']);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function getUserMedicalRecordAndAllergies(string $id): ?Prescription
    {
        return Prescription::with(['medications', 'patient', 'patient.user'])->find($id);
    }
    
    public function update(string $id,string $patientId,string $doctorId,string $instructions,?string $startDate,?string $endDate,array $medications): ?Prescription 
    {
        DB::beginTransaction();
        try {
            $prescription = Prescription::find($id);
            
            if (!$prescription) {
                return null;
            }
            
            $prescription->setPatientId($patientId)
                ->setDoctorId($doctorId)
                ->setInstructions($instructions)
                ->setStartDate($startDate)
                ->setEndDate($endDate);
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
            MedicationPrescription::where('prescription_id', $id)->delete();
            $deleted = Prescription::destroy($id);
            
            DB::commit();
            return $deleted > 0;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function addMedicationToPrescription(string $prescriptionId,string $medicationId,string $dosage,string $frequency,string $duration): MedicationPrescription
    {
        $medicationPrescription = new MedicationPrescription();
        $medicationPrescription->setPrescriptionId($prescriptionId)
            ->setMedicationId($medicationId)
            ->setDosage($dosage)
            ->setFrequency($frequency)
            ->setDuration($duration);
        $medicationPrescription->save();
        
        return $medicationPrescription;
    }
    
    public function removeMedicationFromPrescription(string $prescriptionId, string $medicationId): bool
    {
        return MedicationPrescription::where('prescription_id', $prescriptionId)
            ->where('medication_id', $medicationId)
            ->delete() > 0;
    }
}