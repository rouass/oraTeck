<?php

namespace App\Services;

use App\Repositories\MedicationRepository;
use App\Repositories\AllergyRepository;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MedicationImportService
{
    protected $medicationRepository;
    protected $allergyRepository;
    protected $httpClient;
    
    public function __construct(MedicationRepository $medicationRepository, AllergyRepository $allergyRepository,Client $httpClient) 
    {
        $this->medicationRepository = $medicationRepository;
        $this->allergyRepository = $allergyRepository;
        $this->httpClient = $httpClient;
    }
    
    public function importMedications(int $limit): array
    {
        $config = config('constants.openfda');
        $apiUrl = $config['api_url'];
        $searchParams = $config['search_params'];
        
        try {
            $response = $this->httpClient->get("{$apiUrl}?search={$searchParams}&limit={$limit}");
            $data = json_decode($response->getBody(), true);
            
            return $this->processMedicationData($data['results']);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            throw $e;
        }
    }
    
    protected function prepareMedicationData(array $drug, string $medicationName): array
    {
        $description = isset($drug['description'][0]) ? $drug['description'][0] : '';
        
        $brandName = isset($drug['openfda']['brand_name'][0]) ? $drug['openfda']['brand_name'][0] : $medicationName;
        $genericName = isset($drug['openfda']['generic_name'][0]) ? $drug['openfda']['generic_name'][0] : null;
        
        $manufacturer = isset($drug['openfda']['manufacturer_name'][0]) ? $drug['openfda']['manufacturer_name'][0] : null;
        
        $drugClass = null;
        if (isset($drug['openfda']['pharm_class_epc']) && is_array($drug['openfda']['pharm_class_epc'])) {
            $drugClass = implode(', ', $drug['openfda']['pharm_class_epc']);
        }
        
        $indications = isset($drug['indications_and_usage'][0]) ? $drug['indications_and_usage'][0] : null;
        
        $contraindications = isset($drug['contraindications'][0]) ? $drug['contraindications'][0] : null;
        
        $dosageForm = isset($drug['openfda']['dosage_form'][0]) ? $drug['openfda']['dosage_form'][0] : null;
        $dosageStrength = isset($drug['openfda']['strength'][0]) ? $drug['openfda']['strength'][0] : null;
        $dosageInstructions = isset($drug['dosage_and_administration'][0]) ? $drug['dosage_and_administration'][0] : null;
        
        $sideEffects = isset($drug['adverse_reactions'][0]) ? $drug['adverse_reactions'][0] : null;
        
        $warnings = isset($drug['warnings'][0]) ? $drug['warnings'][0] : null;
        
        $storageInstructions = isset($drug['storage_and_handling'][0]) ? $drug['storage_and_handling'][0] : null;
        
        $prescriptionRequired = false;
        if (isset($drug['openfda']['product_type']) && is_array($drug['openfda']['product_type'])) {
            $prescriptionRequired = in_array('HUMAN PRESCRIPTION DRUG', $drug['openfda']['product_type']);
        }
        
        if (!$sideEffects && isset($drug['adverse_reactions'][0])) {
            $sideEffects = $drug['adverse_reactions'][0];
        }
        
        return [
            'name' => $medicationName,
            'description' => $description,
            'brand_name' => $brandName,
            'generic_name' => $genericName,
            'manufacturer' => $manufacturer,
            'drug_class' => $drugClass,
            'indications' => $indications,
            'contraindications' => $contraindications,
            'dosage_form' => $dosageForm,
            'dosage_strength' => $dosageStrength,
            'dosage_instructions' => $dosageInstructions,
            'side_effects' => $sideEffects,
            'warnings' => $warnings,
            'storage_instructions' => $storageInstructions,
            'prescription_required' => $prescriptionRequired
        ];
    }
    
    protected function processAllergies(string $allergySource, int $medicationId): int
    {
        $allergyTexts = $this->extractAllergies($allergySource);
        $count = 0;
        
        foreach ($allergyTexts as $allergyText) {
            $allergy = $this->allergyRepository->createOrUpdate([
                'name' => $allergyText,
                'severity' => config('constants.allergies.default_severity')
            ]);
            
            $this->allergyRepository->associateWithMedication($allergy->id, $medicationId);
            $count++;
        }
        
        return $count;
    }
    
    protected function extractAllergies(string $text): array
    {
        if (empty($text)) {
            return [];
        }
        
        $foundAllergies = [];
        $commonAllergies = config('constants.allergies.common_allergies');
        
        foreach ($commonAllergies as $allergy) {
            if (stripos($text, $allergy) !== false) {
                $foundAllergies[] = ucfirst($allergy);
            }
        }
        
        $allergyPatterns = config('constants.allergies.allergy_patterns');
        
        if (empty($foundAllergies)) {
            foreach ($allergyPatterns as $pattern) {
                if (preg_match_all($pattern, $text, $matches)) {
                    foreach ($matches[0] as $match) {
                        $trimmed = trim($match);
                        if (strlen($trimmed) > 10 && strlen($trimmed) < 150) {
                            $foundAllergies[] = $trimmed;
                        }
                    }
                }
            }
        }
        
        return array_unique($foundAllergies);
    }

    protected $progressBar = null;

public function setProgressBar($progressBar)
{
    $this->progressBar = $progressBar;
    return $this;
}

protected function processMedicationData(array $results): array
{
    $stats = [
        'medicationsAdded' => 0,
        'allergiesAdded' => 0,
        'skippedRecords' => 0,
    ];
    
    foreach ($results as $drug) {
        DB::beginTransaction();
        
        try {
            if (!isset($drug['openfda']['brand_name'][0])) {
                return null;
            } 
            $medicationName =  $drug['openfda']['brand_name'][0];
            
            if (!$medicationName) {
                $stats['skippedRecords']++;
                if ($this->progressBar) {
                    $this->progressBar->advance();
                }
                continue;
            }
            
            $medicationData = $this->prepareMedicationData($drug, $medicationName);
            $medication = $this->medicationRepository->createOrUpdate($medicationData);
            
            $stats['medicationsAdded']++;
            
            $allergySource = $drug['adverse_reactions'][0] ?? $drug['warnings'][0] ?? '';
            
            if (!empty($allergySource)) {
                $allergyCount = $this->processAllergies($allergySource, $medication->id);
                $stats['allergiesAdded'] += $allergyCount;
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error processing medication: " . $e->getMessage());
            $stats['skippedRecords']++;
        }
        
        if ($this->progressBar) {
            $this->progressBar->advance();
        }
    }
    
    return $stats;
}
}