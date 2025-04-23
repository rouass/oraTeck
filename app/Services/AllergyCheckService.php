<?php

namespace App\Services;

use App\Interfaces\AllergyCheckServiceInterface;
use App\Interfaces\AllergyRepositoryInterface;
use App\Interfaces\MedicationRepositoryInterface;

class AllergyCheckService implements AllergyCheckServiceInterface
{
    private $allergyRepository;
    private $medicationRepository;
    
    public function __construct(AllergyRepositoryInterface $allergyRepository,MedicationRepositoryInterface $medicationRepository) 
    {
        $this->allergyRepository = $allergyRepository;
        $this->medicationRepository = $medicationRepository;
    }
    
    public function checkMedicationAllergies(int $patientId, array $medicationIds): array
    {
        $patientAllergies = $this->allergyRepository->getAllergiesByPatientId($patientId);
        $medications = $this->medicationRepository->getMedicationsByIds($medicationIds);
        
        $conflicts = [];
        $hasConflicts = false;
        
        foreach ($medications as $medication) {
            $medicationAllergies = $medication->allergies;
            
            foreach ($patientAllergies as $patientAllergy) {
                if ($medicationAllergies->contains('id', $patientAllergy->getId())) {
                    $hasConflicts = true;
                    $conflicts[] = [
                        'medication_id' => $medication->id,
                        'medication_name' => $medication->name,
                        'allergy_id' => $patientAllergy->getId(),
                        'allergy_name' => $patientAllergy->getName(),
                        'severity' => $patientAllergy->getSeverity()
                    ];
                }
            }
        }
        
        return [
            'has_conflicts' => $hasConflicts,
            'conflicts' => $conflicts
        ];
    }
}