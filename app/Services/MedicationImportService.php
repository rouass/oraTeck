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
    
    public function __construct(MedicationRepository $medicationRepository, AllergyRepository $allergyRepository, Client $httpClient) 
    {
        $this->medicationRepository = $medicationRepository;
        $this->allergyRepository = $allergyRepository;
        $this->httpClient = $httpClient;
    }
    
    public function importMedications(int $limit): array
    {
        return $this->importMedicationsBatch(0, $limit);
    }
    public function importMedicationsBatch(int $start, int $limit): array
    {
        $config = config('constants.openfda');
        $apiUrl = $config['api_url'];
        $searchParams = $config['search_params'];
        
        try {
            $response = $this->httpClient->get("{$apiUrl}?search={$searchParams}&skip={$start}&limit={$limit}");
            $data = json_decode($response->getBody(), true);
            
            return $this->processMedicationData($data['results'] ?? []);
        } catch (\Exception $e) {
            Log::error("Error fetching medications batch from OpenFDA: " . $e->getMessage());
            throw $e;
        }
    }
    
    protected function prepareMedicationData(array $drug, string $medicationName): array
    {
        return [
            'name' => $medicationName,
            'description' => isset($drug['description'][0]) ? $drug['description'][0] : '',
            'brand_name' => isset($drug['openfda']['brand_name'][0]) ? $drug['openfda']['brand_name'][0] : $medicationName,
            'generic_name' => isset($drug['openfda']['generic_name'][0]) ? $drug['openfda']['generic_name'][0] : '',
            'manufacturer' => isset($drug['openfda']['manufacturer_name'][0]) ? $drug['openfda']['manufacturer_name'][0] : '',
            'drug_class' => isset($drug['openfda']['pharm_class_epc']) && is_array($drug['openfda']['pharm_class_epc']) ? 
                            implode(', ', $drug['openfda']['pharm_class_epc']) : '',
            'indications' => isset($drug['indications_and_usage'][0]) ? $drug['indications_and_usage'][0] : '',
            'contraindications' => isset($drug['contraindications'][0]) ? $drug['contraindications'][0] : '',
            'dosage_form' => isset($drug['openfda']['dosage_form'][0]) ? $drug['openfda']['dosage_form'][0] : '',
            'dosage_strength' => isset($drug['openfda']['strength'][0]) ? $drug['openfda']['strength'][0] : '',
            'dosage_instructions' => isset($drug['dosage_and_administration'][0]) ? $drug['dosage_and_administration'][0] : '',
            'route' => isset($drug['openfda']['route'][0]) ? $drug['openfda']['route'][0] : '',
            'side_effects' => isset($drug['adverse_reactions'][0]) ? $drug['adverse_reactions'][0] : '',
            'warnings' => isset($drug['warnings'][0]) ? $drug['warnings'][0] : '',
            'drug_interactions' => isset($drug['drug_interactions'][0]) ? $drug['drug_interactions'][0] : '',
            'storage_instructions' => isset($drug['storage_and_handling'][0]) ? $drug['storage_and_handling'][0] : '',
            'prescription_required' => isset($drug['openfda']['product_type']) && 
                                      is_array($drug['openfda']['product_type']) && 
                                      in_array('HUMAN PRESCRIPTION DRUG', $drug['openfda']['product_type']) ? true : false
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
            $medicationName = $drug['openfda']['brand_name'][0] ?? 
                              $drug['openfda']['generic_name'][0] ?? 
                              $drug['openfda']['substance_name'][0] ?? 
                              'Unknown Medication';
            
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