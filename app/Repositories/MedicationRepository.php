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
        $medication->setDescription($medicationData['description']||null);
        $medication->setSideEffects($medicationData['side_effects']||null);
        // $medication->setManufacturer($medicationData['manufacturer']||null);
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
        } else {
            $options = $this->generateStandardDosageOptions($medication);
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
        
        $standardOptions = $this->generateStandardDosageOptions($medication);
        
        $options = array_merge($options, $standardOptions);
        $options = $this->removeDuplicateDosages($options);
        
        return $options;
    }
    
    private function generateStandardDosageOptions(Medication $medication): array
    {
        $options = [];
        $drugClass = strtolower($medication->drug_class ?? '');
        $dosageForm = strtolower($medication->dosage_form ?? '');
        $dosageStrength = $medication->dosage_strength ?? '';
        
        $strengthValue = null;
        $strengthUnit = null;
        
        if (preg_match('/(\d+(?:\.\d+)?)\s*(mg|g|ml|mcg)/i', $dosageStrength, $matches)) {
            $strengthValue = $matches[1];
            $strengthUnit = strtolower($matches[2]);
        }
        
        if (strpos($drugClass, 'antibiotic') !== false) {
            $options[] = [
                'strength' => $dosageStrength,
                'form' => $dosageForm,
                'route' => $this->determineRoute($dosageForm),
                'frequency' => 'Every 8 hours',
                'description' => 'Standard antibiotic dosing'
            ];
            
            $options[] = [
                'strength' => $dosageStrength,
                'form' => $dosageForm,
                'route' => $this->determineRoute($dosageForm),
                'frequency' => 'Every 12 hours',
                'description' => 'Extended interval dosing'
            ];
        } elseif (strpos($drugClass, 'analgesic') !== false || strpos($drugClass, 'pain') !== false) {
            $options[] = [
                'strength' => $dosageStrength,
                'form' => $dosageForm,
                'route' => $this->determineRoute($dosageForm),
                'frequency' => 'Every 4-6 hours as needed',
                'description' => 'For pain management'
            ];
            
            $options[] = [
                'strength' => $dosageStrength,
                'form' => $dosageForm,
                'route' => $this->determineRoute($dosageForm),
                'frequency' => 'Every 6-8 hours',
                'description' => 'Regular dosing for pain control'
            ];
        } else {
            if ($strengthValue && $strengthUnit) {
                $options[] = [
                    'strength' => $dosageStrength,
                    'form' => $dosageForm,
                    'route' => $this->determineRoute($dosageForm),
                    'frequency' => 'Once daily',
                    'description' => 'Standard daily dosing'
                ];
                
                $options[] = [
                    'strength' => $dosageStrength,
                    'form' => $dosageForm,
                    'route' => $this->determineRoute($dosageForm),
                    'frequency' => 'Twice daily',
                    'description' => 'Divided dose for better efficacy'
                ];
            }
        }
        
        if (empty($options)) {
            $options[] = [
                'strength' => $dosageStrength ?: 'As prescribed',
                'form' => $dosageForm ?: 'Unknown',
                'route' => $this->determineRoute($dosageForm),
                'frequency' => 'As directed',
                'description' => 'Consult medication guidelines for specific dosing'
            ];
        }
        
        return $options;
    }
    
    private function determineRoute(string $dosageForm): string
    {
        $dosageForm = strtolower($dosageForm);
        
        if (strpos($dosageForm, 'tablet') !== false || strpos($dosageForm, 'capsule') !== false) {
            return 'Oral';
        } elseif (strpos($dosageForm, 'injection') !== false || strpos($dosageForm, 'injectable') !== false) {
            return 'Intravenous';
        } elseif (strpos($dosageForm, 'cream') !== false || strpos($dosageForm, 'ointment') !== false) {
            return 'Topical';
        } elseif (strpos($dosageForm, 'eye') !== false) {
            return 'Ophthalmic';
        } elseif (strpos($dosageForm, 'ear') !== false) {
            return 'Otic';
        } elseif (strpos($dosageForm, 'nasal') !== false) {
            return 'Intranasal';
        } elseif (strpos($dosageForm, 'inhaler') !== false || strpos($dosageForm, 'inhalation') !== false) {
            return 'Inhalation';
        } elseif (strpos($dosageForm, 'rectal') !== false) {
            return 'Rectal';
        } elseif (strpos($dosageForm, 'vaginal') !== false) {
            return 'Vaginal';
        } else {
            return 'As directed';
        }
    }
    
    private function removeDuplicateDosages(array $options): array
    {
        $uniqueOptions = [];
        $seen = [];
        
        foreach ($options as $option) {
            $key = $option['strength'] . '_' . $option['frequency'];
            
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $uniqueOptions[] = $option;
            }
        }
        
        return $uniqueOptions;
    }
}