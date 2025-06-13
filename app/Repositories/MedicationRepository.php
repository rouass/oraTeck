<?php

namespace App\Repositories;

use App\Models\Medication;
use App\Interfaces\MedicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MedicationRepository implements MedicationRepositoryInterface
{
    public function createOrUpdate(array $data): Medication
    {
        return Medication::updateOrCreate(
            ['name' => $data['name']],
            $data
        );
    }
    
    public function findByName(string $name): ?Medication
    {
        return Medication::where('name', $name)->first();
    }
    
    public function getMedicationsByIds(array $medicationIds): Collection
    {
        return Medication::whereIn('id', $medicationIds)->get();
    }

    public function findById(int $id): ?Medication
    {
        return Medication::find($id);
    }
    
    public function searchByName(string $query): Collection
    {
        return Medication::where('name', 'LIKE', "%{$query}%")
            ->orWhere('brand_name', 'LIKE', "%{$query}%")
            ->orWhere('generic_name', 'LIKE', "%{$query}%")
            ->orderBy('name')
            ->get();
    }
    
    public function getDosageOptions(int $id): array
    {
        $medication = $this->findById($id);
        
        if (!$medication) {
            return [];
        }
        
        $dosageOptions = $this->parseDosageInformation($medication);
        
        return $dosageOptions;
    }

    public function createMedication(array $medicationData): Medication
    {
        $medication = new Medication();
        $medication->setName($medicationData['name']);
        $medication->setDescription($medicationData['description'] ?? null);
        $medication->setSideEffects($medicationData['side_effects'] ?? null);
        // $medication->setManufacturer($medicationData['manufacturer'] ?? null);
        $medication->save();
        return $medication;
    }
    
    private function parseDosageInformation(Medication $medication): array
    {
        $options = [];
    
        $dosageStrength = $medication->dosage_strength;
        $dosageForm = $medication->dosage_form;
    
        if ($medication->dosage_instructions && $dosageStrength && $dosageForm) {
            $instructions = $this->parseInstructions($medication->dosage_instructions);
            $options = $this->generateDosageOptions($medication, $dosageStrength, $dosageForm, $instructions);
        } 
    
        return $options;
    }

    private function parseInstructions(string $instructions): array
    {
        $lines = preg_split('/[\n;]+/', $instructions);
        $parsed = [];
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) {
                continue;
            }
            
            if (preg_match('/(\d+(?:\.\d+)?)\s*(mg|g|ml|mcg)/i', $line, $matches)) {
                $amount = $matches[1];
                $unit = strtolower($matches[2]);
            } else {
                continue;
            }
            
            $frequency = null;
            if (preg_match('/(once|twice|three times|four times)\s+daily|every\s+(\d+)\s+hours/i', $line, $freqMatches)) {
                $frequency = $freqMatches[0];
            }
            
            $parsed[] = [
                'amount'       => $amount,
                'unit'         => $unit,
                'frequency'    => $frequency,
                'instructions' => $line,
            ];
        }
        
        return $parsed;
    }

    private function generateDosageOptions(Medication $medication, string $dosageStrength, string $dosageForm, array $parsedInstructions): array
    {
        $options = [];
        
        foreach ($parsedInstructions as $instruction) {
            $options[] = [
                'strength' => $instruction['amount'] . ' ' . $instruction['unit'],
                'form' => $dosageForm,
                'route' => $this->determineRoute($dosageForm),
                'frequency' => $instruction['frequency'] ?? 'As directed',
                'description' => $instruction['instructions']
            ];
        }
        
        $standardOptions = [];
        $options = array_merge($options, $standardOptions);
        $options = $this->removeDuplicateDosages($options);
        
        return $options;
    }
    
    private function determineRoute(string $dosageForm): string
    {
        $routes = [
            'tablet' => 'oral',
            'capsule' => 'oral',
            'syrup' => 'oral',
            'injection' => 'intravenous',
            'cream' => 'topical',
            'ointment' => 'topical'
        ];
        
        return $routes[strtolower($dosageForm)] ?? 'oral';
    }
    
    private function removeDuplicateDosages(array $options): array
    {
        $unique = [];
        $seen = [];
        
        foreach ($options as $option) {
            $key = $option['strength'] . '|' . $option['form'] . '|' . $option['frequency'];
            if (!in_array($key, $seen)) {
                $seen[] = $key;
                $unique[] = $option;
            }
        }
        
        return $unique;
    }
}